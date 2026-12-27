<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrolment;
use App\Models\Lesson;
use App\Models\Question;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

/** The student side: find a course, enrol, study, take the quiz, get the certificate. */
class StudyController extends Controller
{
    public function catalogue(Request $request): View
    {
        $data = $request->validate(['q' => 'nullable|string|max:100']);

        return view('catalogue', ['courses' => Course::with('instructor')->withCount('lessons', 'enrolments')->where('published', true)
            ->when($data['q'] ?? null, fn ($q, $text) => $q->where('title', 'like', '%'.addcslashes($text, '%_\\').'%'))
            ->latest('id')->paginate(12)->withQueryString()]);
    }

    public function mine(Request $request): View
    {
        return view('my-courses', ['enrolments' => Enrolment::with('course.instructor')->where('user_id', $request->user()->id)->latest('id')->get()]);
    }

    public function course(Request $request, Course $course): View
    {
        $enrolment = $this->find($request, $course);
        abort_unless($course->published || $enrolment || ($request->user() && $course->isManagedBy($request->user())), 404);

        return view('course', [
            'course' => $course->load('instructor', 'lessons')->loadCount('questions'),
            'enrolment' => $enrolment?->load('attempts'),
            'finished' => $enrolment?->finishedLessons() ?? collect(),
        ]);
    }

    public function enrol(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->published, 404);
        Enrolment::firstOrCreate(['user_id' => $request->user()->id, 'course_id' => $course->id]);

        return redirect("/courses/$course->id")->with('ok', 'You are enrolled.');
    }

    public function lesson(Request $request, Lesson $lesson): View
    {
        $enrolment = $this->find($request, $lesson->course);
        abort_unless($enrolment || $lesson->course->isManagedBy($request->user()), 403, 'Enrol in the course to read its lessons.');
        $ids = $lesson->course->lessons()->pluck('id');

        return view('lesson', [
            'lesson' => $lesson, 'enrolment' => $enrolment,
            'finished' => $enrolment && $enrolment->finishedLessons()->contains($lesson->id),
            'next' => $ids->get($ids->search($lesson->id) + 1),
        ]);
    }

    public function finish(Request $request, Lesson $lesson): RedirectResponse
    {
        $enrolment = $this->find($request, $lesson->course) ?? abort(403);
        $lesson->finishedBy()->syncWithoutDetaching([$request->user()->id]);
        $enrolment->completeIfReady();
        $ids = $lesson->course->lessons()->pluck('id');
        $next = $ids->get($ids->search($lesson->id) + 1);

        return redirect($next ? "/lessons/$next" : "/courses/$lesson->course_id")->with('ok', 'Lesson finished.');
    }

    public function quiz(Request $request, Course $course): View
    {
        $this->find($request, $course) ?? abort(403, 'Enrol in the course first.');

        // The right answers are left out, so they never reach the browser.
        return view('quiz', ['course' => $course, 'questions' => $course->questions()->get(['id', 'text', 'options'])]);
    }

    public function answer(Request $request, Course $course): RedirectResponse
    {
        $enrolment = $this->find($request, $course) ?? abort(403);
        $questions = $course->questions;
        abort_if($questions->isEmpty(), 404);
        $data = $request->validate(['answers' => 'required|array', 'answers.*' => 'integer|min:0']);
        if ($questions->contains(fn (Question $q) => ! isset($data['answers'][$q->id]))) {
            return back()->withErrors('Answer every question.')->withInput();
        }

        $right = $questions->filter(fn (Question $q) => (int) $data['answers'][$q->id] === $q->answer)->count();
        $percent = intdiv(100 * $right, $questions->count());
        $passed = $percent >= $course->pass_percent;
        $enrolment->attempts()->create(['percent' => $percent, 'passed' => $passed]);
        $enrolment->completeIfReady();

        return redirect("/courses/$course->id")->with('ok', "You answered $right of {$questions->count()} correctly ($percent%). ".($passed ? 'You passed.' : "You need $course->pass_percent%. Try again."));
    }

    public function certificate(Request $request, Enrolment $enrolment): Response
    {
        abort_unless($enrolment->user_id === $request->user()->id && $enrolment->certificate, 404);

        return Pdf::loadView('certificate', ['enrolment' => $enrolment->load('user', 'course.instructor')])->setPaper('a4', 'landscape')->download("certificate-$enrolment->certificate.pdf");
    }

    /** Anyone with the code can check that a certificate is real. */
    public function verify(Request $request): View
    {
        $code = $request->validate(['code' => 'nullable|string|max:20'])['code'] ?? null;

        return view('verify', ['code' => $code, 'enrolment' => $code ? Enrolment::with('user', 'course')->firstWhere('certificate', strtoupper(trim($code))) : null]);
    }

    private function find(Request $request, Course $course): ?Enrolment
    {
        return $request->user() ? Enrolment::where('course_id', $course->id)->where('user_id', $request->user()->id)->first() : null;
    }
}
