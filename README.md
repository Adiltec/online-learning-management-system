# LearnTrack: online learning management system

Students enrol in courses, read lessons, pass a quiz and get a certificate. Instructors build courses and follow their students.

**Built with:** PHP 8.3+, Laravel 13, MySQL, Blade, Bootstrap 5

![Course](docs/screenshot.png)

## Features

- Public course list with search
- Enrolment, lessons in order, and progress in percent
- Quiz with a pass mark. Students can try again
- PDF certificate, with a public page to check that its code is real
- Instructors create courses, lessons and questions, and publish when ready
- Progress and scores per student, exported as PDF, Excel or CSV
- Admin, instructor and student roles

## How the code works

| Part | File | What it does |
| --- | --- | --- |
| Progress and completion | `app/Models/Enrolment.php` | Works out progress and issues the certificate |
| Student side | `app/Http/Controllers/StudyController.php` | Catalogue, enrolment, lessons, quiz and certificate |
| Instructor side | `app/Http/Controllers/TeachController.php` | Courses, lessons, questions and student progress |
| Access | `app/Models/Course.php` | `isManagedBy()` decides who may edit a course |
| Certificate | `resources/views/certificate.blade.php` | The page that becomes the PDF |

Three decisions worth knowing:

1. **Quiz answers never reach the browser.** The quiz page gets only the questions and options. The server does the marking.
2. **The certificate has two conditions.** Every lesson is finished and the quiz is passed, in any order. The check runs after both actions.
3. **Lesson addresses are tied to their course.** Laravel's `scopeBindings()` refuses a lesson of one course under the address of another, so instructors cannot reach each other's content.

## Run it

You need PHP 8.3 or newer (with `pdo_mysql`, `gd`, `zip` and `intl`), Composer and MySQL.

```
composer install
cp .env.example .env
php artisan key:generate
```

Create a MySQL database called `learntrack`. In `.env`, fill in `DB_USERNAME`, `DB_PASSWORD` and a `SEED_PASSWORD` of your choice. Then:

```
php artisan migrate --seed
php artisan serve
```

Open http://localhost:8000 and log in as `admin@example.com`, `instructor@example.com` or `student@example.com` with your `SEED_PASSWORD`. All sample data is made up.

## Tests

```
php artisan test
```

The tests use SQLite in memory (`pdo_sqlite`). The migrations and sample data were also run on MySQL 8.0.

## Limits

- Videos are links. There is no video upload.
- A new lesson lowers the progress of students who are still studying, but it does not take away certificates.
- Quizzes have one right answer for each question and no time limit.
