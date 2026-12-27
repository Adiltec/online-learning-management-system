<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Question;
use App\Support\Export;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/** The instructor side. Instructors manage their own courses, and an admin manages all of them. */
class TeachController extends Controller
{
    public function index(Request $request): View
    {
        return view('teach', ['courses' => Course::with('instructor')->withCount(['lessons', 'enrolments', 'enrolments as completed_count' => fn ($q) => $q->whereNotNull('completed_at')])
            ->when(! $request->user()->hasRole('admin'), fn ($q) => $q->where('instructor_id', $request->user()->id))->latest('id')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $course = new Course($this->validated($request));
        $course->instructor_id = $request->user()->id;
        $course->save();

        return redirect("/teach/$course->id")->with('ok', 'Course created. Add lessons, then publish it.');
    }

    public function edit(Request $request, Course $course): View
    {
        $this->own($request, $course);

        return view('teach-course', ['course' => $course->load('lessons', 'questions'), 'students' => $this->students($course)]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $this->own($request, $course);
        $data = $this->validated($request) + ['published' => $request->boolean('published')];
        if ($data['published'] && ! $course->lessons()->exists()) {
            return back()->withErrors('Add a lesson before you publish the course.');
        }
        $course->update($data);

        return back()->with('ok', 'Course saved.');
    }

    public function saveLesson(Request $request, Course $course, ?Lesson $lesson = null): RedirectResponse
    {
        $this->own($request, $course);
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'body' => 'required|string|max:50000',
            'video_url' => 'nullable|url:https|max:255',
            'position' => 'required|integer|between:1,999',
        ]);
        $lesson ? $lesson->update($data) : $course->lessons()->create($data);

        return back()->with('ok', 'Lesson saved.');
    }

    public function deleteLesson(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $this->own($request, $course);
        $lesson->delete();

        return back()->with('ok', 'Lesson deleted.');
    }

    public function addQuestion(Request $request, Course $course): RedirectResponse
    {
        $this->own($request, $course);
        $data = $request->validate([
            'text' => 'required|string|max:255',
            'options' => 'required|string|max:2000',
            'answer' => 'required|integer|min:1',
        ]);
        // One option per line. The person counts from 1 and the list counts from 0.
        $options = array_values(array_filter(array_map('trim', preg_split('/\R/', $data['options'])), fn ($line) => $line !== ''));
        if (count($options) < 2 || count($options) > 8 || $data['answer'] > count($options)) {
            return back()->withErrors('Write 2 to 8 options, one per line, and give the number of the right one.')->withInput();
        }
        $course->questions()->create(['text' => $data['text'], 'options' => $options, 'answer' => $data['answer'] - 1]);

        return back()->with('ok', 'Question added.');
    }

    public function deleteQuestion(Request $request, Course $course, Question $question): RedirectResponse
    {
        $this->own($request, $course);
        $question->delete();

        return back()->with('ok', 'Question deleted.');
    }

    public function export(Request $request, Course $course, string $format): Response
    {
        $this->own($request, $course);

        return Export::download($format, "Students of $course->title", ['Name', 'Email', 'Enrolled', 'Lessons finished', 'Best score %', 'Completed'],
            $this->students($course)->map(fn ($s) => [$s->user->name, $s->user->email, $s->created_at->toDateString(), $s->lessons_done, $s->attempts_max_percent, $s->completed_at?->toDateString()]));
    }

    private function students(Course $course): Collection
    {
        // The subquery counts all finished lessons at once, not with one query for each student.
        return $course->enrolments()->with('user')->withMax('attempts', 'percent')->addSelect(['lessons_done' => DB::table('lesson_user')->join('lessons', 'lessons.id', '=', 'lesson_user.lesson_id')
            ->whereColumn('lesson_user.user_id', 'enrolments.user_id')->whereColumn('lessons.course_id', 'enrolments.course_id')->selectRaw('COUNT(*)')])->latest('id')->get();
    }

    private function own(Request $request, Course $course): void
    {
        abort_unless($course->isManagedBy($request->user()), 404);
    }

    private function validated(Request $request): array
    {
        return $request->validate(['title' => 'required|string|max:150', 'summary' => 'required|string|max:2000', 'pass_percent' => 'required|integer|between:1,100']);
    }
}
