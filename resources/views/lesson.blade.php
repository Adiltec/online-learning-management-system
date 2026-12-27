@extends('layout')
@section('title', $lesson->title)
@section('body')
<p><a href="/courses/{{ $lesson->course_id }}">{{ $lesson->course->title }}</a></p>
<article style="max-width: 44rem"><h1 class="h3">{{ $lesson->title }}</h1><div class="fs-5 mb-4" style="white-space: pre-line">{{ $lesson->body }}</div>
@if($lesson->video_url)<p><a href="{{ $lesson->video_url }}" rel="noopener" target="_blank">Watch the video (opens a new tab)</a></p>@endif</article>
@if($enrolment && ! $finished)<form method="post" action="/lessons/{{ $lesson->id }}/finish">@csrf<button class="btn btn-primary">Mark as finished</button></form>
@elseif($next)<a class="btn btn-primary" href="/lessons/{{ $next }}">Next lesson</a>@else<a class="btn btn-primary" href="/courses/{{ $lesson->course_id }}">Back to the course</a>@endif
@endsection
