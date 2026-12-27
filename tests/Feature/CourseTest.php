<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrolment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseTest extends TestCase
{
    use RefreshDatabase;

    private User $teacher;

    private User $student;

    private Course $course;

    protected function setUp(): void
    {
        parent::setUp();
        [$this->teacher, $this->student] = [$this->user('teacher', 'instructor'), $this->user('student', 'student')];
        $this->course = $this->course($this->teacher);
        $this->actingAs($this->student);
    }

    private function user(string $name, string $role): User
    {
        $user = new User(['name' => "User $name", 'email' => "$name@example.com", 'password' => 'test-only-pass']);
        $user->role = $role;
        $user->save();

        return $user;
    }

    private function course(User $teacher, bool $published = true): Course
    {
        $course = new Course(['title' => 'Sample course', 'summary' => 'Text', 'published' => $published]);
        $course->instructor_id = $teacher->id;
        $course->save();
        foreach ([1, 2] as $n) {
            $course->lessons()->create(['title' => "Lesson $n", 'body' => "Secret text $n", 'position' => $n]);
        }
        foreach ([0, 1, 1] as $answer) {
            $course->questions()->create(['text' => 'Which?', 'options' => ['a', 'b'], 'answer' => $answer]);
        }

        return $course;
    }

    private function answer(array $choices)
    {
        return $this->post("/courses/{$this->course->id}/quiz", ['answers' => array_combine($this->course->questions->pluck('id')->all(), $choices)]);
    }

    public function test_from_enrolment_to_certificate(): void
    {
        $url = "/courses/{$this->course->id}";
        $this->post("$url/enrol")->assertRedirect($url);
        $this->post("$url/enrol");
        $enrolment = Enrolment::sole(); // enrolling twice makes one record

        $this->answer([0, 1, 1])->assertSessionHas('ok', 'You answered 3 of 3 correctly (100%). You passed.');
        $this->assertNull($enrolment->fresh()->certificate); // the lessons are still open
        $this->get("/certificates/$enrolment->id")->assertNotFound();
        $this->post('/lessons/1/finish')->assertRedirect('/lessons/2');
        $this->assertSame(50, $enrolment->fresh()->progress());
        $this->post('/lessons/2/finish')->assertRedirect($url);

        $code = $enrolment->fresh()->certificate;
        $this->assertStringStartsWith('C-', $code);
        $this->assertStringStartsWith('%PDF', $this->get("/certificates/$enrolment->id")->assertOk()->getContent());
        $this->post('/logout');
        $this->get('/verify?code='.strtolower($code))->assertOk()->assertSee('User student');
        $this->get('/verify?code=C-WRONG')->assertSee('No certificate has this code');
    }

    public function test_a_low_score_does_not_pass(): void
    {
        $this->post("/courses/{$this->course->id}/enrol");
        $this->post('/lessons/1/finish');
        $this->post('/lessons/2/finish');
        $this->answer([0, 1, 0])->assertSessionHas('ok'); // 66%, and 70% is needed
        $this->assertNull(Enrolment::sole()->certificate);
        $this->post("/courses/{$this->course->id}/quiz", ['answers' => [1 => 0]])->assertSessionHasErrors();
        $this->answer([0, 1, 1]);
        $this->assertNotNull(Enrolment::sole()->certificate);
    }

    public function test_the_quiz_page_does_not_contain_the_answers(): void
    {
        $this->post("/courses/{$this->course->id}/enrol");
        $page = $this->get("/courses/{$this->course->id}/quiz")->assertOk();
        $this->assertNull($page->viewData('questions')->first()->answer);
    }

    public function test_lessons_need_an_enrolment(): void
    {
        $this->get("/courses/{$this->course->id}")->assertOk()->assertDontSee('/lessons/1');
        $this->get('/lessons/1')->assertForbidden();
        $this->post('/lessons/1/finish')->assertForbidden();
        $this->get("/courses/{$this->course->id}/quiz")->assertForbidden();
        $this->answer([0, 1, 1])->assertForbidden();
    }

    public function test_certificates_are_private_to_their_owner(): void
    {
        $e = Enrolment::create(['user_id' => $this->teacher->id, 'course_id' => $this->course->id]);
        $e->forceFill(['certificate' => 'C-X', 'completed_at' => now()])->save();
        $this->get("/certificates/$e->id")->assertNotFound();
    }

    public function test_drafts_are_hidden(): void
    {
        $draft = $this->course($this->teacher, false);
        $this->get("/courses/$draft->id")->assertNotFound();
        $this->post("/courses/$draft->id/enrol")->assertNotFound();
        $this->actingAs($this->teacher)->get("/courses/$draft->id")->assertOk();
    }

    public function test_instructors_manage_only_their_own_courses(): void
    {
        $this->get('/teach')->assertForbidden();
        $this->actingAs($this->user('other', 'instructor'));
        $url = "/teach/{$this->course->id}";
        $this->get($url)->assertNotFound();
        $this->put($url, ['title' => 'x'])->assertNotFound();
        $this->delete("$url/lessons/1")->assertNotFound();
        $this->get("$url/students/csv")->assertNotFound();
        // A lesson of another course cannot be reached through the address of an own course.
        $this->post('/teach', ['title' => 'Mine', 'summary' => 'x', 'pass_percent' => 50])->assertRedirect('/teach/2');
        $this->delete('/teach/2/lessons/1')->assertNotFound();
        $this->put('/teach/2', ['title' => 'Mine', 'summary' => 'x', 'pass_percent' => 50, 'published' => 1])->assertSessionHasErrors();
    }

    public function test_instructor_edits_course_and_sees_progress(): void
    {
        $this->post("/courses/{$this->course->id}/enrol");
        $this->post('/lessons/1/finish');
        $this->answer([0, 0, 0]);
        $this->actingAs($this->teacher);
        $url = "/teach/{$this->course->id}";
        $this->get('/teach')->assertOk();
        $this->get($url)->assertOk()->assertSee('User student')->assertSee('33%');
        $this->assertStringContainsString('student@example.com', $this->get("$url/students/csv")->streamedContent());
        $this->post("$url/questions", ['text' => 'New?', 'options' => "one\n\n two ", 'answer' => 3])->assertSessionHasErrors();
        $this->post("$url/questions", ['text' => 'New?', 'options' => "one\n\n two ", 'answer' => 2])->assertSessionHasNoErrors();
        $this->assertSame([['one', 'two'], 1], [$this->course->questions()->get()->last()->options, $this->course->questions()->get()->last()->answer]);
        $this->post("$url/lessons", ['title' => 'L', 'body' => 'B', 'position' => 3, 'video_url' => 'javascript:alert(1)'])->assertSessionHasErrors('video_url');
        $this->post("$url/lessons", ['title' => 'L', 'body' => '<script>x</script>', 'position' => 3])->assertSessionHasNoErrors();
        $this->get('/lessons/3')->assertOk()->assertDontSee('<script>x</script>', false);
    }

    public function test_public_pages(): void
    {
        $this->post('/logout');
        $this->get('/')->assertOk()->assertSee('Sample course');
        $this->get("/courses/{$this->course->id}")->assertOk()->assertSee('Log in to enrol');
        $this->get('/register')->assertOk();
    }
}
