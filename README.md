# Laravel General Knowledge Quiz

10 random questions, 4 answers each, 15-second timer per question, score and answer review at the end.
No login needed. Stack: Laravel 12, Blade, Tailwind (Vite), Alpine.js (CDN), SQLite or MySQL.

## Setup

1. Create a fresh project (needs PHP 8.2+, Composer, Node.js):

       composer create-project laravel/laravel quiz-app
       cd quiz-app

2. Copy the folders from this zip (`app`, `database`, `resources`, `routes`) into the project and accept overwriting `routes/web.php`.

3. Set up the database and sample questions (SQLite works out of the box):

       php artisan migrate
       php artisan db:seed --class=QuestionSeeder

4. Install and run:

       npm install
       npm run dev          # keep this running
       php artisan serve    # in a second terminal

5. Open http://127.0.0.1:8000

## Settings

In `app/Http/Controllers/QuizController.php`:
- `QUESTIONS_PER_QUIZ`: number of questions per game
- `SECONDS_PER_QUESTION`: timer length

## Add your own questions

Add rows to `database/seeders/QuestionSeeder.php` (question, 4 options, number of the correct option), then run the seeder again.

## How the timer works

Alpine.js shows the countdown and submits the form when it hits zero. The server also records when each question was shown, so refreshing the page does not reset the clock and late answers count as unanswered.
