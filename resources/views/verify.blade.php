@extends('layout')
@section('title', 'Check a certificate')
@section('body')
<h1 class="h4 mb-3">Check a certificate</h1><form class="d-flex gap-2 mb-3" style="max-width: 30rem"><input class="form-control" name="code" value="{{ $code }}" maxlength="20" placeholder="C-XXXXXXXXXXXX" aria-label="Certificate code" required><button class="btn btn-primary">Check</button></form>
@if($enrolment)<div class="alert alert-success">Real. {{ $enrolment->user->name }} completed "{{ $enrolment->course->title }}" on {{ $enrolment->completed_at->format('j F Y') }}.</div>@elseif($code)<div class="alert alert-warning">No certificate has this code.</div>@endif
@endsection
