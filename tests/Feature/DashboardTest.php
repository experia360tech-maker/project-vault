<?php

namespace Tests\Feature;

use App\Vault;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    public function test_dashboard_and_editor_offer_copy_actions_without_rendering_passwords(): void
    {
        $vault = $this->createMock(Vault::class);
        $vault->method('owner')->willReturn(['email' => 'owner@example.test', 'hash' => 'hash', 'fingerprint' => 'owner']);
        $vault->method('all')->willReturn([[
            'id' => 'shop', 'version' => 1, 'parent_id' => 'team', 'name' => 'Shop',
            'domain_expiry' => '2020-01-01',
            'accounts' => ['admin' => ['role' => 'Admin', 'login' => 'admin@example.test', 'password' => 'private-fixture']],
        ]]);
        $vault->method('groups')->willReturn(['team' => ['name' => 'Team', 'count' => 1]]);
        $this->app->instance(Vault::class, $vault);
        $this->withSession(['owner' => 'owner']);

        $this->get('/projects')->assertOk()
            ->assertSee('Notifications')->assertSee('Shop · Domain')
            ->assertSee('Grid view')->assertSee('Login coverage')
            ->assertSee('Copy password')->assertDontSee('private-fixture');

        $this->get('/websites/shop')->assertOk()
            ->assertSee('Edit website')->assertSee('Shop')->assertSee('Team')
            ->assertSee('admin@example.test')->assertDontSee('private-fixture')
            ->assertDontSee('Save website')->assertDontSee('Delete website');

        $this->get('/websites/shop/edit')->assertOk()
            ->assertSee('Copy email')->assertSee('Copy password')->assertDontSee('private-fixture');
    }

    public function test_website_details_show_saved_links_and_renewal_statuses_and_escape_notes(): void
    {
        $this->travelTo(now('Asia/Kolkata')->setDate(2026, 12, 31)->startOfDay());
        $site = [
            'name' => 'Shop', 'frontend' => ['url' => 'https://shop.test/#/', 'platform' => 'Vercel'],
            'notes' => "Previous Vercel URL: https://shop.vercel.app\n<b>Reference only</b>",
            'domain_expiry' => '2026-12-31', 'hosting_expiry' => '2027-01-30',
        ];

        $this->view('deployment-details', compact('site'))
            ->assertSee('href="https://shop.test/#/"', false)
            ->assertSee('href="https://shop.vercel.app"', false)
            ->assertSee('Expires today')->assertSee('Due soon')
            ->assertSee('<b>Reference only</b>')->assertDontSee('<b>Reference only</b>', false);

        $site['notes'] = 'Previous Vercel URL: https://shop.vercel.app.example.test';
        $this->view('deployment-details', compact('site'))
            ->assertDontSee('Open deployment')->assertSee('Not recorded');
    }
}
