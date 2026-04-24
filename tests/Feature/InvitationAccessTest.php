<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class InvitationAccessTest extends TestCase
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

    private function userWithRole(string $role, ?Company $company = null): User
    {
        $user = User::factory()->create([
            'company_id' => $company?->id,
        ]);
        $user->assignRole($role);

        return $user;
    }

    public function test_sales_cannot_access_invite_form(): void
    {
        $sales = $this->userWithRole('Sales', Company::create(['name' => 'C1']));

        $this->actingAs($sales)
            ->get(route('invite.create'))
            ->assertForbidden();
    }

    public function test_superadmin_can_invite_admin_when_company_is_provided(): void
    {
        $superAdmin = $this->userWithRole('SuperAdmin');
        $company = Company::create(['name' => 'Client Co']);

        $this->actingAs($superAdmin)
            ->post(route('invite.store'), [
                'name' => 'New Admin',
                'email' => 'new-admin@example.com',
                'role' => 'Admin',
                'company_id' => $company->id,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'email' => 'new-admin@example.com',
            'company_id' => $company->id,
        ]);
    }

    public function test_superadmin_cannot_invite_without_company_id(): void
    {
        $superAdmin = $this->userWithRole('SuperAdmin');

        $this->actingAs($superAdmin)
            ->post(route('invite.store'), [
                'name' => 'Orphan Admin',
                'email' => 'orphan-admin@example.com',
                'role' => 'Admin',
            ])
            ->assertSessionHasErrors('company_id');
    }

    public function test_admin_can_invite_admin_and_member_within_company(): void
    {
        $company = Company::create(['name' => 'C2']);
        $admin = $this->userWithRole('Admin', $company);

        $this->actingAs($admin)
            ->post(route('invite.store'), [
                'name' => 'Child Admin',
                'email' => 'child-admin@example.com',
                'role' => 'Admin',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->actingAs($admin)
            ->post(route('invite.store'), [
                'name' => 'Child Member',
                'email' => 'child-member@example.com',
                'role' => 'Member',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'email' => 'child-admin@example.com',
            'company_id' => $company->id,
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'child-member@example.com',
            'company_id' => $company->id,
        ]);
    }
}
