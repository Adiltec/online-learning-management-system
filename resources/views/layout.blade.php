<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Home') | LearnTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --accent: #6d28d9; }
        body { background: #f5f6f8; }
        .navbar { background: var(--accent); }
        .btn-primary { --bs-btn-bg: var(--accent); --bs-btn-border-color: var(--accent); --bs-btn-hover-bg: #111827; --bs-btn-hover-border-color: #111827; }
        .card { border: 1px solid #e3e6eb; }
        .stat { font-size: 1.5rem; font-weight: 600; font-variant-numeric: tabular-nums; }
        td.num, th.num { text-align: right; font-variant-numeric: tabular-nums; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="/">LearnTrack</a>
        @auth
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto">
                    @include('nav')
                    @if(auth()->user()->hasRole('admin'))
                        <li class="nav-item"><a class="nav-link {{ request()->is('users*') ? 'active' : '' }}" href="/users">Users</a></li>
                    @endif
                </ul>
                <form method="post" action="/logout" class="d-flex align-items-center gap-3">
                    @csrf
                    <span class="text-white small">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                    <button class="btn btn-sm btn-outline-light">Log out</button>
                </form>
            </div>
        @endauth
    </div>
</nav>
<main class="container pb-5">
    @if(session('ok'))<div class="alert alert-success" role="status">{{ session('ok') }}</div>@endif
    @if($errors->any())
        <div class="alert alert-danger" role="alert"><ul class="mb-0 ps-3">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    @yield('body')
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
