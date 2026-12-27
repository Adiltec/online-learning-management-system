<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrolment;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        SampleUsers::make('admin@example.com', 'Admin', 'admin');
        $teacher = SampleUsers::make('instructor@example.com', 'Sample Instructor', 'instructor');
        $student = SampleUsers::make('student@example.com', 'Sample Student', 'student');
        if (Course::exists()) {
            return;
        }

        foreach ([
            ['SQL for beginners', 'Read and change data in a database, step by step.', [
                ['What a table is', "A table keeps one kind of thing, for example customers.\n\nEach row is one customer. Each column is one fact about that customer, such as the name."],
                ['Reading rows with SELECT', "SELECT name FROM customers; shows one column of every row.\n\nAdd WHERE to choose rows: SELECT name FROM customers WHERE city = 'Kandy';"],
                ['Joining two tables', "An order stores the id of its customer. A JOIN uses that id to show the order next to the customer's name."],
            ], [
                ['Which word chooses rows?', ['SELECT', 'WHERE', 'FROM'], 1],
                ['What does a row hold?', ['One thing, such as one customer', 'One fact about all customers'], 0],
                ['What does a JOIN do?', ['Deletes duplicates', 'Sorts rows', 'Combines rows of two tables'], 2],
            ]],
            ['Clear writing at work', 'Short lessons for better emails and reports.', [
                ['Start with the point', 'Say what you need in the first sentence. Give the background after it.'],
                ['Use short sentences', 'One idea in each sentence. Read it aloud. If you run out of breath, split it.'],
            ], []],
        ] as [$title, $summary, $lessons, $questions]) {
            $course = new Course(['title' => $title, 'summary' => $summary, 'published' => true]);
            $course->instructor_id = $teacher->id;
            $course->save();
            foreach ($lessons as $i => [$name, $body]) {
                $course->lessons()->create(['title' => $name, 'body' => $body, 'position' => $i + 1]);
            }
            foreach ($questions as [$text, $options, $answer]) {
                $course->questions()->create(compact('text', 'options', 'answer'));
            }
        }
        $first = Course::first();
        Enrolment::create(['user_id' => $student->id, 'course_id' => $first->id]);
        $first->lessons->first()->finishedBy()->attach($student);
    }
}
