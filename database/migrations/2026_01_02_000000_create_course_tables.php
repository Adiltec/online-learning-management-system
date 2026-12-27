<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('instructor_id')->constrained('users')->restrictOnDelete();
            $t->string('title', 150);
            $t->text('summary');
            $t->unsignedTinyInteger('pass_percent')->default(70);
            $t->boolean('published')->default(false);
            $t->timestamps();
        });
        Schema::create('lessons', function (Blueprint $t) {
            $t->id();
            $t->foreignId('course_id')->constrained()->cascadeOnDelete();
            $t->string('title', 150);
            $t->text('body');
            $t->string('video_url')->nullable();
            $t->unsignedSmallInteger('position');
            $t->timestamps();
        });
        // Options are a JSON list. "answer" is the place of the right one in that list.
        Schema::create('questions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('course_id')->constrained()->cascadeOnDelete();
            $t->string('text');
            $t->json('options');
            $t->unsignedTinyInteger('answer');
            $t->timestamps();
        });
        Schema::create('enrolments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('course_id')->constrained()->restrictOnDelete();
            $t->string('certificate', 20)->nullable()->unique();
            $t->timestamp('completed_at')->nullable();
            $t->timestamps();
            $t->unique(['user_id', 'course_id']);
        });
        Schema::create('lesson_user', function (Blueprint $t) {
            $t->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->primary(['lesson_id', 'user_id']);
        });
        Schema::create('attempts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('enrolment_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('percent');
            $t->boolean('passed');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['attempts', 'lesson_user', 'enrolments', 'questions', 'lessons', 'courses'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
