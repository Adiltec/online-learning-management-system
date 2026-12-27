@extends('layout')
@section('title', 'Courses')
@section('body')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3"><h1 class="h4">Courses</h1><form class="d-flex gap-2"><input class="form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Search" aria-label="Search courses"><button class="btn btn-primary">Search</button></form></div>
<div class="row g-3">@forelse($courses as $c)<div class="col-md-6 col-lg-4"><div class="card h-100"><div class="card-body"><h2 class="h5"><a href="/courses/{{ $c->id }}">{{ $c->title }}</a></h2><p>{{ str($c->summary)->limit(150) }}</p><p class="text-secondary mb-0">{{ $c->instructor->name }}. {{ $c->lessons_count }} lessons, {{ $c->enrolments_count }} students</p></div></div></div>@empty<p>No courses found.</p>@endforelse</div>
<div class="mt-3">{{ $courses->links('pagination::bootstrap-5') }}</div>
@guest<p class="mt-3"><a href="/login">Log in</a> or <a href="/register">create an account</a> to enrol. You can also <a href="/verify">check a certificate</a>.</p>@endguest
@endsection
