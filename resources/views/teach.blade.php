@extends('layout')
@section('title', 'Teach')
@section('body')
<h1 class="h4 mb-3">Courses I manage</h1>
<div class="card mb-3"><div class="card-body table-responsive"><table class="table mb-0"><thead><tr><th>Course</th><th>Instructor</th><th>State</th><th class="num">Lessons</th><th class="num">Students</th><th class="num">Completed</th></tr></thead><tbody>
@forelse($courses as $c)<tr><td><a href="/teach/{{ $c->id }}">{{ $c->title }}</a></td><td>{{ $c->instructor->name }}</td><td>{{ $c->published ? 'published' : 'draft' }}</td><td class="num">{{ $c->lessons_count }}</td><td class="num">{{ $c->enrolments_count }}</td><td class="num">{{ $c->completed_count }}</td></tr>@empty<tr><td colspan="6">No courses yet.</td></tr>@endforelse</tbody></table></div></div>
<div class="card"><div class="card-body"><h2 class="h5">New course</h2><form method="post" action="/teach" class="row g-3">@csrf @include('course-fields', ['course' => null])<div class="col-12"><button class="btn btn-primary">Create course</button></div></form></div></div>
@endsection
