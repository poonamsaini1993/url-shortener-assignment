<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InvitationController extends Controller
{
    public function create()
    {
        $user = auth()->user();

        if (!$user->hasAnyRole(['SuperAdmin', 'Admin'])) {
            abort(403, 'Only SuperAdmin and Admin can invite users.');
        }

        return view('invite.create', [
            'companies' => Company::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if (!$user->hasAnyRole(['SuperAdmin', 'Admin'])) {
            abort(403, 'Only SuperAdmin and Admin can invite users.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['Admin', 'Member', 'Sales', 'Manager'])],
            'company_id' => ['nullable', 'integer', 'exists:companies,id'],
        ]);

        if ($user->hasRole('SuperAdmin') && empty($validated['company_id'])) {
            return back()
                ->withErrors(['company_id' => 'Company is required for invitations.'])
                ->withInput();
        }

        $companyId = $user->hasRole('SuperAdmin')
            ? ($validated['company_id'] ?? null)
            : $user->company_id;

        $newUser = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt('123456'),
            'company_id' => $companyId,
        ]);

        $newUser->assignRole($validated['role']);

        Invitation::create([
            'email' => $validated['email'],
            'role' => $validated['role'],
            'company_id' => $companyId,
            'invited_by' => $user->id,
        ]);

        return back()->with('success', 'User invited');
    }
}
