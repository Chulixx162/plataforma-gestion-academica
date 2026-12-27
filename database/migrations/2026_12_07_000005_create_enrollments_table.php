<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apprentice_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('course_id')->constrained('courses')->restrictOnDelete();
            $table->date('enrollment_date');
            $table->enum('status', ['activa', 'retirada', 'aprobada', 'reprobada'])->default('activa');
            $table->decimal('final_average', 4, 2)->default(0.00);
            $table->boolean('is_at_risk')->default(false);
            $table->timestamps();

            $table->unique(['apprentice_id', 'course_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
