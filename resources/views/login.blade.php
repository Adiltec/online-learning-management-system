@extends('layout')
@section('title', 'Log in')
@section('body')
<div class="card mx-auto" style="max-width: 400px"><div class="card-body p-4">
    <h1 class="h4 mb-3">Log in</h1>
    <form method="post" action="/login">
        @csrf
        <label class="form-label" for="email">Email</label>
        <input class="form-control mb-3" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
        <label class="form-label" for="password">Password</label>
        <input class="form-control mb-3" id="password" type="password" name="password" autocomplete="current-password" required>
        <div class="form-check mb-3"><input class="form-check-input" id="remember" type="checkbox" name="remember" value="1"><label class="form-check-label" for="remember">Keep me logged in</label></div>
        <button class="btn btn-primary w-100">Log in</button>
    </form>
    @yield('below-login')
</div></div>
@endsection
