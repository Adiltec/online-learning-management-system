<!doctype html>
<html lang="en"><head><meta charset="utf-8"><style>
body { font-family: DejaVu Sans, sans-serif; text-align: center; color: #1f2937; }
.frame { border: 6px double #6d28d9; padding: 70px 40px; margin: 20px; }
h1 { font-size: 38px; margin: 0 0 30px; } .name { font-size: 30px; margin: 20px; } .course { font-size: 22px; }
</style></head><body><div class="frame"><h1>Certificate of completion</h1><p>This confirms that</p><p class="name">{{ $enrolment->user->name }}</p><p>finished the course</p><p class="course">{{ $enrolment->course->title }}</p>
<p>{{ $enrolment->completed_at->format('j F Y') }}</p><p>Instructor: {{ $enrolment->course->instructor->name }}</p><p>Certificate code: {{ $enrolment->certificate }}<br>Check it at {{ url('/verify') }}</p></div></body></html>
