<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requested_by')->constrained('users')->restrictOnDelete();
            $table->enum('target_type', ['apprentice', 'course']);
            $table->unsignedBigInteger('target_id');
            $table->enum('risk_level', ['bajo', 'medio', 'alto']);
            $table->longText('summary');
            $table->longText('recommendations');
            $table->json('metrics_snapshot')->nullable();
            $table->timestamp('generated_at')->useCurrent();
            $table->timestamps();

            $table->index(['target_type', 'target_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_reports');
    }
};
