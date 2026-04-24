@extends('layouts.app')

@section('title', 'Sales / Manager Dashboard')

@section('header')
        <h2 class="h4 mb-0">Sales / Manager Dashboard</h2>
@endsection

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Short URLs</div>
                <div class="card-body">
                    <p class="text-muted mb-2">Short URL creation is disabled for all users. You can still view your company&rsquo;s URLs assigned to you.</p>
                    <a href="{{ route('urls.index') }}" class="btn btn-sm btn-outline-primary">View short URLs</a>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-2">My assigned URLs</h6>
                    <p class="display-6 mb-0">{{ $myUrls->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold">My recent short URLs</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Short Code</th>
                            <th>URL</th>
                            <th class="text-end">Total clicks</th>
                            <th>Company</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($myUrls as $url)
                            <tr>
                                <td>{{ $url->short_code }}</td>
                                <td class="text-break">{{ $url->original_url }}</td>
                                <td class="text-end">{{ number_format($url->clicks_count ?? 0) }}</td>
                                <td>{{ $url->company?->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-muted">No URLs assigned yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
