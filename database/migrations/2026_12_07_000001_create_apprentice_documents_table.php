<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('apprentice_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('apprentice_id')->constrained('users')->cascadeOnDelete();
            $table->string('document_name');
            $table->string('document_type', 50);
            $table->string('file_path');
            $table->timestamp('uploaded_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('apprentice_documents');
    }
};
