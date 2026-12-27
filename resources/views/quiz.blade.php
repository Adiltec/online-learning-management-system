@extends('layout')
@section('title', 'Quiz')
@section('body')
<h1 class="h4">Quiz: {{ $course->title }}</h1><p>You need {{ $course->pass_percent }}% to pass, and you can try again.</p>
<form method="post" action="/courses/{{ $course->id }}/quiz">@csrf
@foreach($questions as $q)<fieldset class="card mb-3"><div class="card-body"><legend class="fs-6 fw-semibold">{{ $loop->iteration }}. {{ $q->text }}</legend>
@foreach($q->options as $i => $option)<div class="form-check"><input class="form-check-input" type="radio" id="q{{ $q->id }}-{{ $i }}" name="answers[{{ $q->id }}]" value="{{ $i }}" @checked(old("answers.$q->id") === (string) $i) required><label class="form-check-label" for="q{{ $q->id }}-{{ $i }}">{{ $option }}</label></div>@endforeach</div></fieldset>@endforeach
<button class="btn btn-primary">Send answers</button></form>
@endsection
