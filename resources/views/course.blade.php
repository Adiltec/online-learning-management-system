@extends('layout')
@section('title', $course->title)
@section('body')
<h1 class="h4">{{ $course->title }}</h1><p class="text-secondary">{{ $course->instructor->name }}</p><p style="max-width: 44rem; white-space: pre-line">{{ $course->summary }}</p>
@if($enrolment?->certificate)<div class="alert alert-success">Completed. Certificate {{ $enrolment->certificate }}. <a href="/certificates/{{ $enrolment->id }}">Download it</a></div>
@elseif(! $enrolment && $course->published)@auth<form method="post" action="/courses/{{ $course->id }}/enrol" class="mb-3">@csrf<button class="btn btn-primary">Enrol</button></form>@else<p><a class="btn btn-primary" href="/login">Log in to enrol</a></p>@endauth @endif
<div class="card mb-3"><div class="card-body"><h2 class="h5">Lessons</h2><ol class="mb-0">@forelse($course->lessons as $l)<li class="py-1">@if($enrolment || (auth()->check() && $course->isManagedBy(auth()->user())))<a href="/lessons/{{ $l->id }}">{{ $l->title }}</a>@else{{ $l->title }}@endif @if($finished->contains($l->id))<span class="badge text-bg-success">finished</span>@endif</li>@empty<li>No lessons yet.</li>@endforelse</ol></div></div>
@if($course->questions_count)<div class="card"><div class="card-body"><h2 class="h5">Quiz</h2><p>{{ $course->questions_count }} questions. You need {{ $course->pass_percent }}% to pass.</p>
@if($enrolment)<a class="btn btn-primary" href="/courses/{{ $course->id }}/quiz">Take the quiz</a>
@if($enrolment->attempts->isNotEmpty())<ul class="mt-3 mb-0">@foreach($enrolment->attempts->take(5) as $a)<li>{{ $a->created_at->format('Y-m-d H:i') }}: {{ $a->percent }}%, {{ $a->passed ? 'passed' : 'not passed' }}</li>@endforeach</ul>@endif @endif</div></div>@endif
@endsection
