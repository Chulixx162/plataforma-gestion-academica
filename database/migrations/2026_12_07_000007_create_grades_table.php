<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained('enrollments')->cascadeOnDelete();
            $table->foreignId('evaluation_id')->constrained('evaluations')->cascadeOnDelete();
            $table->decimal('score', 4, 2);
            $table->text('observations')->nullable();
            $table->timestamp('graded_at')->useCurrent();
            $table->timestamps();

            $table->unique(['enrollment_id', 'evaluation_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
