@extends('layout')
@section('title', 'Users')
@section('body')
<h1 class="h4 mb-3">User accounts</h1>
<div class="card mb-4"><div class="table-responsive"><table class="table align-middle mb-0">
    <thead><tr><th>Name</th><th>Email</th><th>Role and access</th></tr></thead>
    <tbody>
    @foreach($users as $u)
        <tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>
            <form method="post" action="/users/{{ $u->id }}" class="d-flex flex-wrap gap-2">
                @csrf @method('PUT')
                <select class="form-select form-select-sm w-auto" name="role" aria-label="Role for {{ $u->name }}">@foreach(\App\Models\User::ROLES as $role)<option @selected($u->role === $role)>{{ $role }}</option>@endforeach</select>
                <select class="form-select form-select-sm w-auto" name="active" aria-label="Access for {{ $u->name }}"><option value="1" @selected($u->active)>Active</option><option value="0" @selected(! $u->active)>Disabled</option></select>
                <button class="btn btn-sm btn-outline-secondary" @disabled($u->is(auth()->user()))>Save</button>
            </form></td></tr>
    @endforeach
    </tbody>
</table></div></div>
{{ $users->links('pagination::bootstrap-5') }}
<div class="card"><div class="card-body">
    <h2 class="h5">Add account</h2>
    <form method="post" action="/users" class="row g-3">
        @csrf
        <div class="col-md-3"><label class="form-label" for="name">Name</label><input class="form-control" id="name" name="name" value="{{ old('name') }}" required></div>
        <div class="col-md-3"><label class="form-label" for="new-email">Email</label><input class="form-control" id="new-email" type="email" name="email" value="{{ old('email') }}" required></div>
        <div class="col-md-3"><label class="form-label" for="new-password">Password (8+ characters)</label><input class="form-control" id="new-password" type="password" name="password" minlength="8" autocomplete="new-password" required></div>
        <div class="col-md-2"><label class="form-label" for="role">Role</label><select class="form-select" id="role" name="role">@foreach(\App\Models\User::ROLES as $role)<option @selected($role === 'student')>{{ $role }}</option>@endforeach</select></div>
        <div class="col-md-1 d-flex align-items-end"><button class="btn btn-primary w-100">Add</button></div>
    </form>
</div></div>
@endsection
