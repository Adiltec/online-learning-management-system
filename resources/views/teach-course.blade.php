@extends('layout')
@section('title', $course->title)
@section('body')
<h1 class="h4 mb-3">{{ $course->title }} <a class="fs-6" href="/courses/{{ $course->id }}">View as student</a></h1>
<div class="card mb-3"><div class="card-body"><form method="post" action="/teach/{{ $course->id }}" class="row g-3">@csrf @method('PUT') @include('course-fields')
<div class="col-12"><div class="form-check mb-3"><input class="form-check-input" type="checkbox" id="published" name="published" value="1" @checked($course->published)><label class="form-check-label" for="published">Published: students can find and enrol</label></div><button class="btn btn-primary">Save course</button></div></form></div></div>
<div class="card mb-3"><div class="card-body"><h2 class="h5">Lessons</h2>
@foreach($course->lessons->push(null) as $l)@php($k = $l?->id ?? 'new')<details class="border-top py-2" @if(! $l && $course->lessons->count() === 1) open @endif><summary>{{ $l ? "$l->position. $l->title" : 'Add a lesson' }}</summary>
<form method="post" action="/teach/{{ $course->id }}/lessons{{ $l ? '/'.$l->id : '' }}" class="row g-2 mt-1">@csrf @if($l) @method('PUT') @endif
<div class="col-md-2"><label class="form-label" for="p-{{ $k }}">Order</label><input class="form-control" id="p-{{ $k }}" type="number" min="1" max="999" name="position" value="{{ $l->position ?? $course->lessons->count() }}" required></div>
<div class="col-md-5"><label class="form-label" for="t-{{ $k }}">Title</label><input class="form-control" id="t-{{ $k }}" name="title" value="{{ $l?->title }}" maxlength="150" required></div>
<div class="col-md-5"><label class="form-label" for="v-{{ $k }}">Video link (optional)</label><input class="form-control" id="v-{{ $k }}" type="url" name="video_url" value="{{ $l?->video_url }}"></div>
<div class="col-12"><label class="form-label" for="b-{{ $k }}">Text</label><textarea class="form-control" id="b-{{ $k }}" name="body" rows="5" required>{{ $l?->body }}</textarea></div>
<div class="col-12"><button class="btn btn-primary btn-sm">Save lesson</button></div></form>
@if($l)<form method="post" action="/teach/{{ $course->id }}/lessons/{{ $l->id }}" class="mt-2" onsubmit="return confirm('Delete this lesson?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Delete lesson</button></form>@endif</details>@endforeach</div></div>
<div class="card mb-3"><div class="card-body"><h2 class="h5">Quiz questions</h2>
@foreach($course->questions as $q)<div class="d-flex justify-content-between border-top py-2"><div><b>{{ $q->text }}</b><ol class="mb-0">@foreach($q->options as $i => $o)<li @if($i === $q->answer) class="text-success fw-semibold" @endif>{{ $o }}{{ $i === $q->answer ? ' (right)' : '' }}</li>@endforeach</ol></div><form method="post" action="/teach/{{ $course->id }}/questions/{{ $q->id }}">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Delete</button></form></div>@endforeach
<form method="post" action="/teach/{{ $course->id }}/questions" class="row g-2 mt-2">@csrf<div class="col-md-9"><label class="form-label" for="text">New question</label><input class="form-control" id="text" name="text" maxlength="255" value="{{ old('text') }}" required></div><div class="col-md-3"><label class="form-label" for="answer">Number of the right option</label><input class="form-control" id="answer" type="number" min="1" max="8" name="answer" value="{{ old('answer', 1) }}" required></div>
<div class="col-12"><label class="form-label" for="options">Options, one per line</label><textarea class="form-control" id="options" name="options" rows="3" required>{{ old('options') }}</textarea></div><div class="col-12"><button class="btn btn-primary btn-sm">Add question</button></div></form></div></div>
<div class="card"><div class="card-body table-responsive"><h2 class="h5">Students</h2><table class="table"><thead><tr><th>Name</th><th>Enrolled</th><th class="num">Lessons finished</th><th class="num">Best score</th><th>Completed</th></tr></thead><tbody>
@forelse($students as $s)<tr><td>{{ $s->user->name }}</td><td>{{ $s->created_at->toDateString() }}</td><td class="num">{{ $s->lessons_done }}</td><td class="num">{{ $s->attempts_max_percent === null ? '' : $s->attempts_max_percent.'%' }}</td><td>{{ $s->completed_at?->toDateString() }}</td></tr>@empty<tr><td colspan="5">No students yet.</td></tr>@endforelse</tbody></table>
Export: @foreach(['csv' => 'CSV', 'xlsx' => 'Excel', 'pdf' => 'PDF'] as $f => $label)<a class="me-2" href="/teach/{{ $course->id }}/students/{{ $f }}">{{ $label }}</a>@endforeach</div></div>
@endsection
