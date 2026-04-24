@extends('layouts.app')

@section('title', 'Client Admin Dashboard')

@section('header')
        <h2 class="h4 mb-0">Client Admin Dashboard</h2>
@endsection

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Visible External URLs</h6>
                    <p class="display-6 mb-0">{{ $externalUrls->count() }}</p>
                    <small class="text-muted">Admin cannot create short URLs.</small>
                    <div class="mt-3">
                        <a href="{{ route('urls.index') }}" class="btn btn-sm btn-outline-secondary">View Filters & Download</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Team Members</h6>
                    <p class="display-6 mb-0">{{ $teamMembers->count() }}</p>
                    <a href="{{ route('invite.create') }}" class="btn btn-sm btn-primary mt-3">Invite Team Member</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Generated Short URLs (Outside Your Company)</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Short Code</th>
                                    <th>URL</th>
                                    <th>Company</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($externalUrls as $url)
                                    <tr>
                                        <td>{{ $url->short_code }}</td>
                                        <td class="text-break">{{ $url->original_url }}</td>
                                        <td>{{ $url->company?->name ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-muted">No visible URLs.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Team Members</div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @forelse($teamMembers as $member)
                            <li class="list-group-item px-0">
                                <div class="fw-semibold">{{ $member->name }}</div>
                                <small class="text-muted">{{ $member->email }}</small>
                            </li>
                        @empty
                            <li class="list-group-item px-0 text-muted">No team members found.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
