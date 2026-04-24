<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\ShortUrlClick;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class ShortUrlAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (['SuperAdmin', 'Admin', 'Member', 'Sales', 'Manager'] as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }
    }

    private function createUserWithRole(string $role, ?Company $company = null): User
    {
        $user = User::factory()->create([
            'company_id' => $company?->id,
        ]);
        $user->assignRole($role);

        return $user;
    }

    public function test_admin_and_member_cannot_create_short_urls(): void
    {
        $company = Company::create(['name' => 'Company One']);

        $admin = $this->createUserWithRole('Admin', $company);
        $member = $this->createUserWithRole('Member', $company);

        $this->actingAs($admin)
            ->post(route('urls.store'), ['original_url' => 'https://example.com/admin'])
            ->assertForbidden();

        $this->actingAs($member)
            ->post(route('urls.store'), ['original_url' => 'https://example.com/member'])
            ->assertForbidden();
    }

    public function test_superadmin_cannot_create_short_urls(): void
    {
        $superAdmin = $this->createUserWithRole('SuperAdmin');

        $this->actingAs($superAdmin)
            ->post(route('urls.store'), ['original_url' => 'https://example.com/superadmin'])
            ->assertForbidden();
    }

    public function test_sales_and_manager_cannot_create_short_urls(): void
    {
        $company = Company::create(['name' => 'Co']);
        $sales = $this->createUserWithRole('Sales', $company);
        $manager = $this->createUserWithRole('Manager', $company);

        $this->actingAs($sales)
            ->post(route('urls.store'), ['original_url' => 'https://example.com/sales'])
            ->assertForbidden();

        $this->actingAs($manager)
            ->post(route('urls.store'), ['original_url' => 'https://example.com/manager'])
            ->assertForbidden();
    }

    public function test_redirect_records_click(): void
    {
        $company = Company::create(['name' => 'Click Co']);
        $sales = $this->createUserWithRole('Sales', $company);

        $url = ShortUrl::create([
            'original_url' => 'https://click-track.test',
            'short_code' => 'CLK001',
            'user_id' => $sales->id,
            'company_id' => $company->id,
        ]);

        $this->actingAs($sales)
            ->get(route('urls.redirect', ['code' => 'CLK001']))
            ->assertRedirect('https://click-track.test');

        $this->assertDatabaseHas('short_url_clicks', ['short_url_id' => $url->id]);
    }

    public function test_admin_url_index_filters_by_clicks_in_period(): void
    {
        $companyA = Company::create(['name' => 'A']);
        $companyB = Company::create(['name' => 'B']);

        $admin = $this->createUserWithRole('Admin', $companyA);
        $salesB = $this->createUserWithRole('Sales', $companyB);

        $withClicks = ShortUrl::create([
            'original_url' => 'https://has-clicks.test',
            'short_code' => 'CLKYES',
            'user_id' => $salesB->id,
            'company_id' => $companyB->id,
        ]);

        $noClicks = ShortUrl::create([
            'original_url' => 'https://no-clicks-yet.test',
            'short_code' => 'CLKNON',
            'user_id' => $salesB->id,
            'company_id' => $companyB->id,
        ]);

        ShortUrlClick::create(['short_url_id' => $withClicks->id]);

        $this->actingAs($admin)
            ->get(route('urls.index', ['filter' => 'today']))
            ->assertOk()
            ->assertSee('https://has-clicks.test')
            ->assertDontSee('https://no-clicks-yet.test');

        $this->actingAs($admin)
            ->get(route('urls.index'))
            ->assertOk()
            ->assertSee('https://has-clicks.test')
            ->assertSee('https://no-clicks-yet.test');
    }

    public function test_admin_only_sees_short_urls_not_created_in_own_company(): void
    {
        $companyA = Company::create(['name' => 'Company A']);
        $companyB = Company::create(['name' => 'Company B']);

        $admin = $this->createUserWithRole('Admin', $companyA);
        $salesInCompanyA = $this->createUserWithRole('Sales', $companyA);
        $salesInCompanyB = $this->createUserWithRole('Sales', $companyB);

        ShortUrl::create([
            'original_url' => 'https://internal-a.test',
            'short_code' => 'AAAAAA',
            'user_id' => $salesInCompanyA->id,
            'company_id' => $companyA->id,
        ]);

        ShortUrl::create([
            'original_url' => 'https://external-b.test',
            'short_code' => 'BBBBBB',
            'user_id' => $salesInCompanyB->id,
            'company_id' => $companyB->id,
        ]);

        $this->actingAs($admin)
            ->get(route('urls.index'))
            ->assertOk()
            ->assertDontSee('https://internal-a.test')
            ->assertSee('https://external-b.test');
    }

    public function test_member_only_sees_short_urls_not_created_by_themselves(): void
    {
        $company = Company::create(['name' => 'Company One']);

        $member = $this->createUserWithRole('Member', $company);
        $otherSales = $this->createUserWithRole('Sales', $company);

        ShortUrl::create([
            'original_url' => 'https://mine.test',
            'short_code' => 'CCCCCC',
            'user_id' => $member->id,
            'company_id' => $company->id,
        ]);

        ShortUrl::create([
            'original_url' => 'https://others.test',
            'short_code' => 'DDDDDD',
            'user_id' => $otherSales->id,
            'company_id' => $company->id,
        ]);

        $this->actingAs($member)
            ->get(route('urls.index'))
            ->assertOk()
            ->assertDontSee('https://mine.test')
            ->assertSee('https://others.test');
    }

    public function test_short_urls_are_not_publicly_resolvable_but_redirect_for_authenticated_users(): void
    {
        $company = Company::create(['name' => 'Company One']);
        $sales = $this->createUserWithRole('Sales', $company);

        ShortUrl::create([
            'original_url' => 'https://private-resource.test',
            'short_code' => 'EEEEEE',
            'user_id' => $sales->id,
            'company_id' => $company->id,
        ]);

        $this->get('/r/EEEEEE')
            ->assertRedirect('/login');

        $this->actingAs($sales)
            ->get('/r/EEEEEE')
            ->assertRedirect('https://private-resource.test');
    }
}
