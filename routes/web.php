<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\QuestionTrashController;
use App\Http\Controllers\Admin\QuestionController as AdminQuestionController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\TriviaImportController;
use App\Http\Controllers\QuizController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

/* ---------- Language switch ---------- */
Route::get('/lang/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['en', 'km'], true), 404);
    session(['locale' => $locale]);

    return back();
})->name('lang');

/* ---------- Player (no login) ---------- */
Route::middleware(SetLocale::class)->group(function () {
    Route::get('/', [QuizController::class, 'home'])->name('quiz.home');
    Route::post('/quiz/start', [QuizController::class, 'begin'])->name('quiz.begin');
    Route::get('/quiz/question', [QuizController::class, 'question'])->name('quiz.question');
    Route::post('/quiz/answer', [QuizController::class, 'answer'])->name('quiz.answer');
    Route::get('/quiz/feedback', [QuizController::class, 'feedback'])->name('quiz.feedback');
    Route::post('/quiz/finish', [QuizController::class, 'finish'])->name('quiz.finish');
    Route::get('/quiz/result', [QuizController::class, 'result'])->name('quiz.result');
});

/* ---------- Admin (login required) ---------- */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1');

    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', fn () => redirect()->route('admin.questions.index'))->name('home');
        Route::get('questions/import', [TriviaImportController::class, 'index'])->name('questions.import.form');
        Route::post('questions/import/preview', [TriviaImportController::class, 'preview'])->name('questions.import.preview');
        Route::post('questions/import', [TriviaImportController::class, 'store'])->name('questions.import');
        Route::delete('questions/bulk', [QuestionTrashController::class, 'destroyMany'])->name('questions.bulk');
        Route::get('questions/trash', [QuestionTrashController::class, 'index'])->name('questions.trash');
        Route::post('questions/trash', [QuestionTrashController::class, 'update'])->name('questions.trash.update');
        Route::resource('categories', CategoryController::class)->only('index', 'store', 'destroy');
        Route::resource('questions', AdminQuestionController::class)->except('show');
        Route::get('settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [AdminSettingController::class, 'update'])->name('settings.update');
    });
});
