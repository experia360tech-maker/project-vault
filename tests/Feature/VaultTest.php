<?php

namespace Tests\Feature;

use App\Vault;
use Illuminate\Support\Facades\Hash;
use MongoDB\Client;
use Tests\TestCase;

class VaultTest extends TestCase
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

    public function test_super_admin_creation_takes_precedence_over_legacy_login_and_cannot_overwrite(): void
    {
        $email = 'admin@example.test';
        $password = 'fixture-new-admin';
        $this->artisan('vault:create-admin', ['email' => $email])
            ->expectsQuestion('New super-admin password', $password)
            ->expectsQuestion('Confirm password', $password)->assertSuccessful();
        $vault = app(Vault::class);
        $admin = $vault->database->vault_admins->findOne(['_id' => 'owner']);
        $this->assertSame('super_admin', $admin->role);
        $this->assertTrue(Hash::check($password, $admin->password_hash));
        $this->assertFalse($vault->createAdmin('other@example.test', Hash::make('different-secret')));
        $this->artisan('vault:create-admin')->assertFailed();
        $this->post('/unlock', ['email' => 'superadmin@360.in', 'password' => 'fixture-only-secret'])->assertSessionHasErrors('password');
        $this->post('/unlock', compact('email', 'password'))->assertRedirect('/projects');
        $this->get('/projects')->assertOk()->assertSee($email)->assertDontSee($admin->password_hash);
    }

    public function test_invalid_credentials_never_create_an_admin(): void
    {
        $this->artisan('vault:create-admin', ['email' => 'invalid'])->assertFailed();
        $this->artisan('vault:create-admin')->expectsQuestion('New super-admin password', 'short')->assertFailed();
        $this->artisan('vault:create-admin')->expectsQuestion('New super-admin password', 'long-test-secret')
            ->expectsQuestion('Confirm password', 'different-secret')->assertFailed();
        $this->assertFalse(app(Vault::class)->hasAdmin());
    }

    public function test_owner_can_manage_encrypted_logins(): void
    {
        $this->get('/projects')->assertRedirect('/');
        $this->post('/projects/x/reveal/y')->assertRedirect('/');
        $this->post('/unlock', ['email' => 'superadmin@360.in', 'password' => 'wrong'])->assertSessionHasErrors('password');
        $this->post('/unlock', ['password' => 'fixture-only-secret'])->assertSessionHasErrors('password');
        $this->post('/unlock', ['email' => 'wrong@example.test', 'password' => 'fixture-only-secret'])->assertSessionHasErrors('password');
        $this->post('/unlock', ['email' => 'superadmin@360.in', 'password' => 'fixture-only-secret'])->assertRedirect('/projects');
        $data = ['parent' => 'Studio', 'name' => 'Demo', 'frontend' => ['url' => 'https://example.test', 'branch' => 'main', 'platform' => 'Pages'], 'accounts' => [['role' => 'Editor', 'login' => 'demo@example.test', 'password' => ' private value ']]];
        $this->post('/projects', $data)->assertRedirect('/projects');
        $this->get('/projects')->assertOk()->assertSee('Studio')->assertSee('demo@example.test')->assertSee('Copy email')->assertSee('Copy password')->assertDontSee('private value');
        $row = (new Client(config('services.vault.uri')))->selectCollection($this->database, 'projects')->findOne();
        $this->assertStringNotContainsString('private value', $row->payload);
        $project = app(Vault::class)->all()[0];
        $key = array_key_first($project['accounts']);
        $url = '/projects/'.$project['id'];
        $reveal = $url.'/reveal/'.$key;
        $data['accounts'] = [$key => ['role' => 'Editor', 'login' => 'updated', 'password' => '']];
        $data['version'] = 1;
        $this->post($url, $data)->assertRedirect('/projects');
        $this->post($reveal)->assertExactJson(['password' => ' private value ']);
        $this->post($url, $data)->assertStatus(409);
        $this->delete($url, ['version' => 2])->assertRedirect('/projects');
        $this->assertSame([], app(Vault::class)->all());
        $this->post('/lock')->assertRedirect('/');
        $this->get('/projects')->assertRedirect('/');
    }

    public function test_examples_and_validation(): void
    {
        $this->artisan('vault:examples')->assertSuccessful();
        $this->artisan('vault:examples')->assertSuccessful();
        $this->assertCount(8, app(Vault::class)->all());
        $this->withSession(['owner' => app(Vault::class)->owner()['fingerprint']])->get('/projects')->assertOk()->assertSee('Ecommerce')->assertSee('vendor@glowerora.test')->assertSee('Set password')->assertDontSee('Copy password');
        $this->post('/projects', ['frontend' => ['url' => 'javascript:bad'], 'accounts' => [['password' => 'hidden']]])->assertSessionHasErrors(['name', 'frontend.url', 'accounts.0.role'])->assertSessionMissing('_old_input.accounts');
    }

    public function test_repository_links_and_renewal_reminders_follow_project_scope_and_dates(): void
    {
        $this->travelTo(now('Asia/Kolkata')->setDate(2027, 1, 1)->startOfDay());
        $vault = app(Vault::class);
        $this->withSession(['owner' => $vault->owner()['fingerprint']]);
        $this->post('/parents', ['version' => 0, 'name' => 'Team', 'github' => 'https://github.com/team/shared', 'domain_expiry' => '2027-01-31'])->assertRedirect();
        $key = array_key_first($vault->groups([]));
        $this->post('/projects', ['name' => 'Shop', 'parent_id' => $key, 'github' => 'https://github.com/team/shop', 'frontend_github' => 'https://github.com/team/ui', 'backend_github' => 'https://github.com/team/api', 'domain_expiry' => '2026-12-31', 'hosting_expiry' => '2027-01-01'])->assertRedirect();
        $id = $vault->all()[0]['id'];
        $this->post('/parents', ['version' => 0, 'name' => 'Other', 'hosting_expiry' => '2027-01-02'])->assertRedirect();
        $this->get('/projects')->assertOk()->assertSee('Expires tomorrow');
        $this->get('/projects?group='.$key)->assertOk()->assertSee('https://github.com/team/shared')->assertSee('https://github.com/team/shop')->assertSee('https://github.com/team/ui')->assertSee('https://github.com/team/api')->assertSeeInOrder(['Expired', 'Expires today', 'Expires in 30 days'])->assertDontSee('Expires tomorrow');
        $this->get('/websites/'.$id.'/edit')->assertOk()->assertSee('https://github.com/team/api');
        $this->get('/parents/'.$key.'/edit')->assertOk()->assertSee('2027-01-31');
        $this->post('/projects/'.$id, ['version' => 1, 'name' => 'Shop', 'domain_expiry' => '2027-02-01', 'hosting_expiry' => '', 'github' => ''])->assertRedirect();
        $this->post('/parents/'.$key, ['version' => 1, 'name' => 'Team', 'domain_expiry' => ''])->assertRedirect();
        $this->get('/projects?group='.$key)->assertOk()->assertDontSee('Expiry reminders')->assertDontSee('https://github.com/team/shop')->assertSee('https://github.com/team/shared');
        $this->post('/projects', ['name' => 'Bad', 'github' => 'https://github.com.example.org/a/b', 'backend_github' => 'javascript:bad', 'hosting_expiry' => '2027-02-30'])->assertSessionHasErrors(['github', 'backend_github', 'hosting_expiry']);
    }

    public function test_parent_and_website_notes_are_encrypted_escaped_and_clearable(): void
    {
        $vault = app(Vault::class);
        $this->withSession(['owner' => $vault->owner()['fingerprint']]);
        $this->post('/parents', ['version' => 0, 'name' => 'Team', 'notes' => 'Team instructions'])->assertRedirect();
        $key = array_key_first($vault->groups([]));
        $this->post('/projects', ['parent_id' => $key, 'name' => 'Shop', 'notes' => '<b>Shop instructions</b>'])->assertRedirect();
        $id = $vault->all()[0]['id'];
        $this->assertStringNotContainsString('Team instructions', $vault->database->parents->findOne(['_id' => $key])->notes);
        $this->assertStringNotContainsString('Shop instructions', $vault->database->projects->findOne(['_id' => $id])->payload);
        $this->get('/projects?group='.$key)->assertOk()->assertSee('Team instructions')->assertSee('<b>Shop instructions</b>')->assertDontSee('<b>Shop instructions</b>', false);
        $this->get('/parents/'.$key.'/edit')->assertSee('Team instructions');
        $this->get('/websites/'.$id.'/edit')->assertSee('<b>Shop instructions</b>');
        $this->post('/parents/'.$key, ['version' => 1, 'name' => 'Team', 'notes' => ''])->assertRedirect();
        $this->post('/projects/'.$id, ['version' => 1, 'name' => 'Shop', 'notes' => ''])->assertRedirect();
        $this->assertNull($vault->groups([])[$key]['notes']);
        $this->assertNull($vault->find($id)['notes']);
    }

    public function test_separate_pages_preserve_logins_and_parent_membership(): void
    {
        $this->get('/websites/create')->assertRedirect('/');
        $this->withSession(['owner' => app(Vault::class)->owner()['fingerprint']])->get('/parents/create')->assertOk()->assertSee('Save parent');
        $this->post('/parents', ['version' => 0, 'name' => 'Team'])->assertRedirect();
        $vault = app(Vault::class);
        $key = array_key_first($vault->groups([]));
        $this->get('/websites/create')->assertOk()->assertSee('Team');
        $this->post('/projects', ['parent_id' => $key, 'name' => 'Shop'])->assertRedirect();
        $id = $vault->all()[0]['id'];
        $url = '/websites/'.$id;
        $this->get($url.'/roles/create')->assertOk()->assertSee('Save login');
        $this->post($url.'/roles', ['version' => 1, 'login' => 'user', 'role' => 'Admin', 'password' => 'saved-secret'])->assertRedirect($url.'/edit');
        $account = array_key_first($vault->find($id)['accounts']);
        $this->get($url.'/roles/'.$account.'/edit')->assertOk()->assertSee('Reveal')->assertDontSee('saved-secret');
        $this->post($url.'/roles/'.$account, ['version' => 2, 'login' => 'member', 'role' => 'Manager'])->assertRedirect();
        $this->get($url.'/edit')->assertOk()->assertSee('member')->assertDontSee('saved-secret');
        $this->post('/projects/'.$id, ['version' => 3, 'parent_id' => $key, 'name' => 'New Shop'])->assertRedirect();
        $this->get('/parents/'.$key.'/edit')->assertOk()->assertSee('Team');
        $this->post('/parents/'.$key, ['version' => 1, 'name' => 'Renamed'])->assertRedirect();
        $this->get('/projects?group='.$key)->assertOk()->assertSee('Renamed')->assertSee('New Shop')->assertSee('Are you sure you want to sign out?')->assertDontSee('saved-secret');
        $this->post('/projects/'.$id.'/reveal/'.$account)->assertExactJson(['password' => 'saved-secret']);
        $this->post($url.'/roles/'.$account, ['version' => 4, 'login' => 'member', 'role' => 'Manager', 'remove' => 1])->assertRedirect();
        $this->assertSame([], $vault->find($id)['accounts']);
    }

    public function test_viewer_can_read_sites_but_cannot_manage_the_vault_or_access_credentials(): void
    {
        $vault = app(Vault::class);
        $email = 'viewer@example.test';
        $password = 'viewer-fixture';
        $vault->database->vault_admins->insertOne([
            '_id' => 'viewer', 'role' => 'viewer', 'email' => $email, 'password_hash' => Hash::make($password),
        ]);
        $vault->save('shop', [
            'name' => 'Shop', 'parent_id' => 'team', 'parent' => 'Team', 'domain_expiry' => '2020-01-01',
            'accounts' => ['admin' => ['role' => 'Manager', 'login' => 'private-login', 'password' => 'private-password']],
        ]);

        $this->post('/unlock', ['email' => $email, 'password' => 'incorrect'])->assertSessionHasErrors('password');
        $this->withSession(['owner' => $vault->owner()['fingerprint']])
            ->post('/unlock', compact('email', 'password'))->assertRedirect('/projects')->assertSessionMissing('owner');

        foreach (['/projects', '/projects?group=team', '/websites/shop'] as $url) {
            $this->get($url)->assertOk()->assertSee('Viewer')->assertSee('Shop')->assertSee('Manager')
                ->assertDontSee('private-login')->assertDontSee('private-password')->assertDontSee('Copy password')
                ->assertDontSee('Add website')->assertDontSee('Edit website')->assertDontSee('Add role')
                ->assertDontSee('data-batch="wake"', false)->assertDontSee('/websites/shop/edit');
        }
        $this->getJson('/monitor/status?scope=all')->assertOk();
        foreach (['/websites/create', '/websites/shop/edit', '/parents/create', '/parents/team/edit', '/websites/shop/roles/create', '/websites/shop/roles/admin/edit'] as $url) {
            $this->get($url)->assertForbidden();
        }
        foreach (['/projects', '/projects/shop', '/projects/shop/reveal/admin', '/parents', '/parents/team', '/websites/shop/roles', '/websites/shop/roles/admin', '/monitor/run', '/monitor/schedule/team'] as $url) {
            $this->postJson($url, ['version' => 1])->assertForbidden();
        }
        $this->delete('/projects/shop', ['version' => 1])->assertForbidden();
        $this->assertSame(1, $vault->find('shop')['version']);
        $this->post('/lock')->assertRedirect('/');
        $this->get('/projects')->assertRedirect('/');
        $this->post('/unlock', compact('email', 'password'))->assertRedirect('/projects');
        $vault->database->vault_admins->deleteOne(['_id' => 'viewer']);
        $this->get('/projects')->assertRedirect('/');
    }

    public function test_only_owner_can_block_and_restore_viewer_access_without_restoring_old_sessions(): void
    {
        $vault = app(Vault::class);
        $email = 'viewer@example.test';
        $password = 'viewer-fixture';
        $vault->database->vault_admins->insertOne([
            '_id' => 'viewer', 'role' => 'viewer', 'email' => $email, 'password_hash' => Hash::make($password),
        ]);
        $owner = $vault->owner()['fingerprint'];
        $this->post('/unlock', compact('email', 'password'))->assertRedirect('/projects');
        $session = session('viewer');
        $this->get('/projects')->assertDontSee('Viewer access');
        $this->post('/viewer/access', ['blocked' => 1])->assertForbidden();
        $this->post('/lock')->assertRedirect('/');
        $this->withSession(['owner' => $owner])->get('/projects')->assertSee($email)->assertSee('Block viewer');
        $this->post('/viewer/access', ['blocked' => 1])->assertRedirect('/projects');
        $this->get('/projects')->assertSee('Unblock viewer');
        $this->post('/lock');
        $this->withSession(['viewer' => $session])->get('/projects')->assertRedirect('/');
        $this->post('/unlock', compact('email', 'password'))->assertSessionHasErrors('password');
        $this->flushSession();
        $this->withSession(['owner' => $owner])->post('/viewer/access', ['blocked' => 0])->assertRedirect('/projects');
        $this->post('/lock');
        $this->withSession(['viewer' => $session])->get('/projects')->assertRedirect('/');
        $this->post('/unlock', compact('email', 'password'))->assertRedirect('/projects');
        $this->get('/projects')->assertOk()->assertSee('Viewer');
    }
}
