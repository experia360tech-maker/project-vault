<?php

namespace Tests\Feature;

use App\BackendMonitor;
use App\Vault;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use MongoDB\Client;
use Tests\TestCase;

class MonitorTest extends TestCase
{
    private string $file;

    private string $database;

    protected function setUp(): void
    {
        parent::setUp();
        $this->file = tempnam(sys_get_temp_dir(), 'owner');
        $this->database = 'vault_test_'.bin2hex(random_bytes(8));
        config(['services.vault.owner' => $this->file, 'services.vault.uri' => getenv('VAULT_TEST_URI') ?: 'mongodb://127.0.0.1:27017', 'services.vault.database' => $this->database]);
        file_put_contents($this->file, Hash::make('fixture-only-secret'));
    }

    protected function tearDown(): void
    {
        unlink($this->file);
        (new Client(config('services.vault.uri')))->dropDatabase($this->database);
        parent::tearDown();
    }

    private function seedSites(): BackendMonitor
    {
        Http::preventStrayRequests();
        $vault = app(Vault::class);
        foreach (['one' => 'Ecommerce', 'two' => 'Ecommerce', 'other' => 'Studio', 'unsafe' => 'Studio'] as $id => $parent) {
            $vault->save($id, ['name' => $id, 'parent' => $parent, 'accounts' => [], 'scheduled' => $id !== 'two', 'backend' => ['url' => $id === 'unsafe' ? 'https://demo.onrender.com@127.0.0.1' : "https://$id.onrender.com"]]);
        }
        $this->withSession(['owner' => app(Vault::class)->owner()['fingerprint']]);

        return app(BackendMonitor::class);
    }

    public function test_parent_wake_includes_only_the_approved_abasthan_endpoint(): void
    {
        $monitor = $this->seedSites();
        config(['services.vault.abasthan_host' => 'approved.abasthan.app']);
        $vault = app(Vault::class);
        foreach (['approved', 'other-host'] as $host) {
            $vault->save($host, ['name' => $host, 'parent' => 'Ecommerce', 'accounts' => [], 'backend' => ['url' => "https://$host.abasthan.app"]]);
        }
        $this->assertNull(BackendMonitor::endpoint(['backend' => ['url' => 'https://approved.abasthan.app'], 'health_path' => '/admin']));
        Http::fake(['https://*.onrender.com/*' => Http::response(), 'https://approved.abasthan.app/api/v1/health' => Http::response()]);
        $this->postJson('/monitor/run', ['scope' => 'parent', 'key' => hash('sha256', 'Ecommerce'), 'mode' => 'wake'])
            ->assertOk()->assertJsonPath('queued', 3)->assertJsonPath('sites.other-host.available', false);
        $monitor->process();
        Http::assertSentCount(3);
        Http::assertSent(fn ($request): bool => $request->url() === 'https://approved.abasthan.app/api/v1/health');
    }

    public function test_parent_pool_checks_only_members_and_records_history(): void
    {
        $this->postJson('/monitor/run', ['scope' => 'all', 'mode' => 'wake'])->assertRedirect('/');
        $monitor = $this->seedSites();
        $group = hash('sha256', 'Ecommerce');
        $this->get('/projects?group='.$group)->assertOk()->assertSee('Save schedule')->assertSee('No scheduler check-in yet')->assertDontSee('Keep the Mac awake')->assertDontSee('other.onrender.com');
        Http::fake(['https://one.onrender.com/api/v1/health' => Http::response(['ok' => true]), 'https://two.onrender.com/api/v1/health' => Http::response([], 502, ['x-render-routing' => 'no-deploy'])]);
        $input = ['scope' => 'parent', 'key' => $group, 'mode' => 'wake'];
        $this->postJson('/monitor/run', $input)->assertOk()->assertJsonPath('queued', 2)->assertJsonPath('sites.one.pending', true)->assertJsonMissingPath('sites.other');
        $this->postJson('/monitor/run', $input)->assertJsonPath('queued', 0);
        $monitor->process();
        Http::assertSentCount(2);
        $this->getJson('/monitor/status?scope=all')->assertOk()->assertJsonPath('sites.one.history.0.ok', true)->assertJsonPath('sites.two.history.0.code', 502)->assertJsonPath('sites.two.history.0.error', 'Render: no deployment')->assertJsonPath('sites.two.pending', true)->assertJsonPath('sites.two.retrying', true)->assertJsonPath('sites.other.history', [])->assertJsonPath('sites.unsafe.available', false);
        $monitor->process();
        Http::assertSentCount(2);
        $this->travel(31)->seconds();
        $monitor->process();
        Http::assertSentCount(3);
        $this->getJson('/monitor/status?scope=all')->assertJsonPath('sites.two.pending', false)->assertJsonCount(2, 'sites.two.history');
    }

    public function test_single_and_global_scopes_handle_connection_failure(): void
    {
        $monitor = $this->seedSites();
        Http::fake(['https://other.onrender.com/*' => Http::failedConnection(), '*' => Http::response('', 204)]);
        $this->postJson('/monitor/run', ['scope' => 'parent', 'mode' => 'wake'])->assertUnprocessable();
        $this->postJson('/monitor/run', ['scope' => 'site', 'key' => 'missing', 'mode' => 'wake'])->assertNotFound();
        $this->postJson('/monitor/run', ['scope' => 'site', 'key' => 'other', 'mode' => 'launch'])->assertJsonPath('queued', 1);
        $monitor->process();
        $this->getJson('/monitor/status?scope=all')->assertJsonPath('sites.other.history.0.ok', false)->assertJsonPath('sites.other.history.0.code', null)->assertJsonPath('sites.other.history.0.error', 'DNS lookup failed')->assertJsonPath('sites.one.history', []);
        $this->postJson('/monitor/run', ['scope' => 'all', 'mode' => 'check'])->assertJsonPath('queued', 3);
        $monitor->process();
        $this->getJson('/monitor/status?scope=all')->assertJsonPath('sites.one.history.0.mode', 'check')->assertJsonCount(2, 'sites.other.history');
    }

    public function test_schedule_uses_india_time_and_respects_opt_out(): void
    {
        $monitor = $this->seedSites();
        $this->travelTo(Carbon::parse('2026-12-29 09:55', 'Asia/Kolkata'));
        Http::fake(['*' => Http::response([], 200)]);
        $group = hash('sha256', 'Ecommerce');
        $path = '/monitor/schedule/'.$group;
        $this->post($path, ['enabled' => 1, 'times' => ['09:55']])->assertSessionHasErrors('days');
        $this->post($path, ['enabled' => 1, 'days' => ['2'], 'times' => ['09:55', '10:10', null]])->assertRedirect();
        $this->assertSame(['09:55', '10:10'], $monitor->settings($group)['times']);
        $monitor->scheduleDue();
        $this->get('/projects?group='.$group)->assertOk()->assertSee('Scheduler active')->assertSee('09:55')->assertSee('10:10');
        $monitor->process();
        $monitor->scheduleDue();
        $monitor->process();
        Http::assertSentCount(1);
        Http::assertSent(fn ($req): bool => $req->url() === 'https://one.onrender.com/api/v1/health');
        $this->post($path, ['days' => ['2'], 'times' => ['10:10']])->assertRedirect();
        $this->travel(15)->minutes();
        $this->get('/projects?group='.$group)->assertOk()->assertSee('Scheduler check-in overdue');
        $monitor->scheduleDue();
        $monitor->process();
        Http::assertSentCount(1);
    }
}
