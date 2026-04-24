@extends('layouts.app')

@section('title', 'Client Member Dashboard')

@section('header')
        <h2 class="h4 mb-0">Client Member Dashboard</h2>
@endsection

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Visible URLs</h6>
                    <p class="display-6 mb-0">{{ $visibleUrls->count() }}</p>
                    <small class="text-muted">Your own URLs are excluded from this list.</small>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-2">Actions</h6>
                    <p class="mb-2 text-danger">Members cannot create short URLs.</p>
                    <a href="{{ route('urls.index') }}" class="btn btn-sm btn-outline-secondary">View Filters & Download</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold">Generated Short URLs</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Short Code</th>
                            <th>URL</th>
                            <th>Created By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($visibleUrls as $url)
                            <tr>
                                <td>{{ $url->short_code }}</td>
                                <td class="text-break">{{ $url->original_url }}</td>
                                <td>{{ $url->user?->name ?? '-' }}</td>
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
@endsection
