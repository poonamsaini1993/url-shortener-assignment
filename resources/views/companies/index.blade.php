@extends('layouts.app')

@section('title', 'Companies')

@section('header')
        <h2 class="h4 mb-0">Companies</h2>
@endsection

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <a href="/companies/create" class="btn btn-primary mb-3">Create Company</a>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Name</th>
                        <th>Users</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($companies as $company)
                        <tr>
                            <td>{{ $company->name }}</td>
                            <td><span class="badge text-bg-info">{{ $company->users_count }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-muted">No companies found.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
