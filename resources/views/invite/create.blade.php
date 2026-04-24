@extends('layouts.app')

@section('title', 'Invite Team Member')

@section('header')
        <h2 class="h4 mb-0">Invite Team Member</h2>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                <form method="POST" action="{{ route('invite.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="">Select role</option>
                            <option value="Admin">Admin</option>
                            <option value="Member">Member</option>
                            <option value="Sales">Sales</option>
                            <option value="Manager">Manager</option>
                        </select>
                    </div>
                    @if(auth()->user()->hasRole('SuperAdmin'))
                        <div class="mb-3">
                            <label class="form-label">Company</label>
                            <select name="company_id" class="form-select @error('company_id') is-invalid @enderror" required>
                                <option value="">Select company</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}" @selected(old('company_id') == $company->id)>{{ $company->name }}</option>
                                @endforeach
                            </select>
                            @error('company_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif
                    <button type="submit" class="btn btn-primary">Send Invitation</button>
                </form>
            </div>
            </div>
        </div>
    </div>
@endsection
