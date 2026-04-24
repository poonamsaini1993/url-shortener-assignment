@extends('layouts.app')

@section('title', 'Generated Short URLs')

@section('header')
        <h2 class="h4 mb-0">Generated Short URLs</h2>
@endsection

@section('content')
    <div class="row g-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="GET" action="{{ route('urls.index') }}" class="row g-2 mb-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label small text-muted mb-1">Click activity</label>
                            <select name="filter" class="form-select">
                                <option value="">All time</option>
                                <option value="today" @selected(($activeFilter ?? '') === 'today')>Clicks today</option>
                                <option value="last_week" @selected(($activeFilter ?? '') === 'last_week')>Clicks last week</option>
                                <option value="last_month" @selected(($activeFilter ?? '') === 'last_month')>Clicks last month</option>
                            </select>
                        </div>
                        <div class="col-6 col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-outline-primary w-100">Apply</button>
                        </div>
                        <div class="col-6 col-md-3 d-flex align-items-end">
                            <a href="{{ route('urls.export', ['filter' => $activeFilter]) }}" class="btn btn-success w-100">Download CSV</a>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Short Code</th>
                                    <th>Original URL</th>
                                    <th class="text-end">{{ $clicksColumnLabel ?? 'Total clicks' }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($urls as $url)
                                    <tr>
                                        <td><span class="badge text-bg-secondary">{{ $url->short_code }}</span></td>
                                        <td class="text-break">{{ $url->original_url }}</td>
                                        <td class="text-end">{{ number_format($url->clicks_count) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-muted">No URLs found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $urls->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
