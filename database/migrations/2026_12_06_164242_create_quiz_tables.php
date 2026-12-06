<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quizzes', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->timestamps();
        });
        Schema::create('questions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('quiz_id')->constrained()->restrictOnDelete();
            $table->text('text');
            $table->text('explanation');
            $table->timestamps();
        });
        Schema::create('options', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('question_id')->constrained()->restrictOnDelete();
            $table->text('text');
            $table->boolean('is_correct');
            $table->timestamps();
        });
        Schema::create('attempts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('quiz_id')->constrained()->restrictOnDelete();
            $table->string('status')->default('in_progress');
            $table->unsignedInteger('correct_count')->nullable();
            $table->unsignedInteger('total')->nullable();
            $table->decimal('percentage', 5, 2)->nullable();
            $table->string('performance_message')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'id']);
        });
        Schema::create('attempt_answers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('attempt_id')->constrained()->restrictOnDelete();
            $table->foreignId('question_id')->constrained()->restrictOnDelete();
            $table->foreignId('option_id')->constrained()->restrictOnDelete();
            $table->boolean('is_correct');
            $table->timestamps();
            $table->unique(['attempt_id', 'question_id']);
        });
        Schema::create('quiz_result_notifications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('attempt_id')->unique()->constrained()->restrictOnDelete();
            $table->string('status')->default('pending');
            $table->text('last_error')->nullable();
            $table->timestamp('processing_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_result_notifications');
        Schema::dropIfExists('attempt_answers');
        Schema::dropIfExists('attempts');
        Schema::dropIfExists('options');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('quizzes');
    }
};
