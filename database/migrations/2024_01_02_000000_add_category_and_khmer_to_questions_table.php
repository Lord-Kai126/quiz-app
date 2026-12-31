<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->string('category')->default('general')->after('id');
            $table->text('question_km')->nullable();
            $table->string('option_1_km')->nullable();
            $table->string('option_2_km')->nullable();
            $table->string('option_3_km')->nullable();
            $table->string('option_4_km')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->dropColumn(['category', 'question_km', 'option_1_km', 'option_2_km', 'option_3_km', 'option_4_km']);
        });
    }
};
