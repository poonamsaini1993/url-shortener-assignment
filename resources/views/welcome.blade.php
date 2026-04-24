<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'URL Shortener') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                            <div>
                                <h1 class="h3 mb-1">URL Shortener</h1>
                                <p class="text-muted mb-0">Role-based short link management for teams.</p>
                            </div>
                            @if (Route::has('login'))
                                <div class="d-flex gap-2">
                                    @auth
                                        <a href="{{ url('/dashboard') }}" class="btn btn-primary">Dashboard</a>
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-outline-primary">Log in</a>
                                        @if (Route::has('register'))
                                            <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                                        @endif
                                    @endauth
                                </div>
                            @endif
                        </div>

                        <div class="row g-4">
                            <div class="col-12 col-md-6">
                                <h2 class="h5">What you can do</h2>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item px-0">Create and manage short URLs</li>
                                    <li class="list-group-item px-0">Filter by time period and export CSV</li>
                                    <li class="list-group-item px-0">Invite team members by role</li>
                                    <li class="list-group-item px-0">Track multi-company access with role rules</li>
                                </ul>
                            </div>
                            <div class="col-12 col-md-6">
                                <h2 class="h5">Resources</h2>
                                <div class="d-grid gap-2">
                                    <a href="https://laravel.com/docs" target="_blank" class="btn btn-outline-secondary">Laravel Documentation</a>
                                    <a href="https://laracasts.com" target="_blank" class="btn btn-outline-secondary">Laracasts</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
