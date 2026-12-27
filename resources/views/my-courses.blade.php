@extends('layout')
@section('title', 'My courses')
@section('body')
<h1 class="h4 mb-3">My courses</h1>
@forelse($enrolments as $e)@php($p = $e->progress())<div class="card mb-3"><div class="card-body"><h2 class="h5"><a href="/courses/{{ $e->course_id }}">{{ $e->course->title }}</a></h2>
<div class="progress mb-2" role="progressbar" aria-label="Progress" aria-valuenow="{{ $p }}" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar" style="width: {{ $p }}%; background: var(--accent)"></div></div>{{ $p }}% of lessons finished
@if($e->certificate). Completed on {{ $e->completed_at->toDateString() }}. <a href="/certificates/{{ $e->id }}">Download certificate</a>@endif</div></div>@empty<p>You are not enrolled yet. <a href="/">Look at the courses</a></p>@endforelse
@endsection
