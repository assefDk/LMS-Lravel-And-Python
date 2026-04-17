<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('quiz_attempts', function (Blueprint $table) {
            $table->id();

            // الاختبار
            $table->foreignId('quiz_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // الطالب
            $table->foreignId('learner_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // المدرس
            $table->foreignId('school_id')
                ->constrained('users')
                ->cascadeOnDelete();


            // العلامة النهائية
            $table->integer('score')->default(0);

            // أوقات
            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();

            // حالة المحاولة
            $table->boolean('is_submitted')->default(false);
            $table->boolean('time_ended')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_attempts');
    }
};
