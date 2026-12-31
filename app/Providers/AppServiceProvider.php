<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Add the admin's own categories to the built-in ones in config/quiz.php.
        try {
            if (! Schema::hasTable('categories')) {
                return;
            }

            $categories = config('quiz.categories');

            foreach (Category::orderBy('id')->get() as $category) {
                $categories[$category->slug] = [
                    'en' => $category->name_en,
                    'km' => $category->name_km ?: $category->name_en,
                ];
            }

            config(['quiz.categories' => $categories]);
        } catch (Throwable $e) {
            report($e); // e.g. the database has not been created yet
        }
    }
}
