@extends('layout')
@section('title', 'Create account')
@section('body')
<div class="card mx-auto" style="max-width: 400px"><div class="card-body p-4"><h1 class="h4 mb-3">Create account</h1>
<form method="post" action="/register">@csrf
@foreach(['name' => ['Name', 'text', 'name'], 'email' => ['Email', 'email', 'username'], 'password' => ['Password (8+ characters)', 'password', 'new-password'], 'password_confirmation' => ['Repeat password', 'password', 'new-password']] as $field => [$label, $type, $auto])
<label class="form-label" for="{{ $field }}">{{ $label }}</label><input class="form-control mb-3" id="{{ $field }}" type="{{ $type }}" name="{{ $field }}" autocomplete="{{ $auto }}" @if($type !== 'password') value="{{ old($field) }}" @endif required>
@endforeach
<button class="btn btn-primary w-100">Create account</button></form><p class="mt-3 mb-0"><a href="/login">I already have an account</a></p></div></div>
@endsection
