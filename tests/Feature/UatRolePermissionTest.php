<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class UatRolePermissionTest extends TestCase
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

    private function makeUser(string $role, ?Company $company = null): User
    {
        $user = User::factory()->create([
            'company_id' => $company?->id,
        ]);
        $user->assignRole($role);

        return $user;
    }

    public function test_negative_non_allowed_roles_cannot_create_short_urls(): void
    {
        $company = Company::create(['name' => 'Blocked Co']);
        $superAdmin = $this->makeUser('SuperAdmin');
        $admin = $this->makeUser('Admin', $company);
        $member = $this->makeUser('Member', $company);
        $sales = $this->makeUser('Sales', $company);
        $manager = $this->makeUser('Manager', $company);

        $this->actingAs($superAdmin)
            ->post(route('urls.store'), ['original_url' => 'https://no-superadmin.test'])
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('urls.store'), ['original_url' => 'https://no-admin.test'])
            ->assertForbidden();

        $this->actingAs($member)
            ->post(route('urls.store'), ['original_url' => 'https://no-member.test'])
            ->assertForbidden();

        $this->actingAs($sales)
            ->post(route('urls.store'), ['original_url' => 'https://no-sales.test'])
            ->assertForbidden();

        $this->actingAs($manager)
            ->post(route('urls.store'), ['original_url' => 'https://no-manager.test'])
            ->assertForbidden();
    }

    public function test_negative_unauthenticated_users_cannot_access_protected_routes(): void
    {
        $this->get(route('urls.index'))->assertRedirect('/login');
        $this->post(route('urls.store'), ['original_url' => 'https://guest.test'])->assertRedirect('/login');
        $this->get(route('urls.redirect', ['code' => 'ABC123']))->assertRedirect('/login');
    }

    public function test_positive_and_negative_admin_and_member_url_visibility_rules(): void
    {
        $companyA = Company::create(['name' => 'A']);
        $companyB = Company::create(['name' => 'B']);

        $admin = $this->makeUser('Admin', $companyA);
        $member = $this->makeUser('Member', $companyA);
        $salesA = $this->makeUser('Sales', $companyA);
        $salesB = $this->makeUser('Sales', $companyB);

        ShortUrl::create([
            'original_url' => 'https://in-own-company.test',
            'short_code' => 'OWNCMP',
            'user_id' => $salesA->id,
            'company_id' => $companyA->id,
        ]);

        ShortUrl::create([
            'original_url' => 'https://outside-company.test',
            'short_code' => 'OUTCMP',
            'user_id' => $salesB->id,
            'company_id' => $companyB->id,
        ]);

        ShortUrl::create([
            'original_url' => 'https://by-member-self.test',
            'short_code' => 'MEMSEL',
            'user_id' => $member->id,
            'company_id' => $companyA->id,
        ]);

        $this->actingAs($admin)
            ->get(route('urls.index'))
            ->assertOk()
            ->assertDontSee('https://in-own-company.test')
            ->assertSee('https://outside-company.test');

        $this->actingAs($member)
            ->get(route('urls.index'))
            ->assertOk()
            ->assertDontSee('https://by-member-self.test')
            ->assertSee('https://outside-company.test');
    }

    public function test_negative_superadmin_cannot_see_all_short_urls(): void
    {
        $company = Company::create(['name' => 'C']);
        $sales = $this->makeUser('Sales', $company);
        $superAdmin = $this->makeUser('SuperAdmin');

        ShortUrl::create([
            'original_url' => 'https://hidden-from-superadmin.test',
            'short_code' => 'SUPHID',
            'user_id' => $sales->id,
            'company_id' => $company->id,
        ]);

        $this->actingAs($superAdmin)
            ->get(route('urls.index'))
            ->assertOk()
            ->assertDontSee('https://hidden-from-superadmin.test');
    }

    public function test_positive_and_negative_invitation_permissions(): void
    {
        $company = Company::create(['name' => 'Invite Co']);
        $otherCompany = Company::create(['name' => 'Invite Co 2']);

        $superAdmin = $this->makeUser('SuperAdmin');
        $admin = $this->makeUser('Admin', $company);
        $sales = $this->makeUser('Sales', $company);

        $this->actingAs($superAdmin)
            ->post(route('invite.store'), [
                'name' => 'Allowed Sales',
                'email' => 'allowed-sales@example.com',
                'role' => 'Sales',
                'company_id' => $otherCompany->id,
            ])
            ->assertStatus(302);

        $this->assertDatabaseHas('users', ['email' => 'allowed-sales@example.com', 'company_id' => $otherCompany->id]);

        $this->actingAs($superAdmin)
            ->post(route('invite.store'), [
                'name' => 'Company Admin',
                'email' => 'company-admin@example.com',
                'role' => 'Admin',
                'company_id' => $otherCompany->id,
            ])
            ->assertStatus(302);

        $this->assertDatabaseHas('users', [
            'email' => 'company-admin@example.com',
            'company_id' => $otherCompany->id,
        ]);

        $this->actingAs($admin)
            ->post(route('invite.store'), [
                'name' => 'Allowed Manager',
                'email' => 'allowed-manager@example.com',
                'role' => 'Manager',
            ])
            ->assertStatus(302);

        $this->actingAs($admin)
            ->post(route('invite.store'), [
                'name' => 'Allowed Member',
                'email' => 'allowed-member@example.com',
                'role' => 'Member',
            ])
            ->assertStatus(302);

        $this->assertDatabaseHas('users', [
            'email' => 'allowed-member@example.com',
            'company_id' => $company->id,
        ]);

        $this->actingAs($sales)
            ->post(route('invite.store'), [
                'name' => 'Blocked By Sales',
                'email' => 'blocked-by-sales@example.com',
                'role' => 'Sales',
            ])
            ->assertForbidden();
    }

    public function test_positive_authenticated_short_url_redirect_still_works(): void
    {
        $company = Company::create(['name' => 'Redirect Co']);
        $sales = $this->makeUser('Sales', $company);

        ShortUrl::create([
            'original_url' => 'https://authenticated-redirect.test',
            'short_code' => 'REDIR1',
            'user_id' => $sales->id,
            'company_id' => $company->id,
        ]);

        $this->actingAs($sales)
            ->get(route('urls.redirect', ['code' => 'REDIR1']))
            ->assertRedirect('https://authenticated-redirect.test');
    }
}
