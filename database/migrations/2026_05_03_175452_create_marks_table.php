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
    Schema::create('marks', function (Blueprint $table) {
        $table->id();
        $table->foreignId('student_id')->constrained()->onDelete('cascade');
        $table->foreignId('subject_id')->constrained()->onDelete('cascade');
        $table->foreignId('term_id')->constrained()->onDelete('cascade');
        $table->decimal('marks_obtained', 5, 2);
        $table->decimal('total_marks', 5, 2)->default(100);
        $table->string('grade')->nullable(); // A, B, C, etc.
        $table->text('remarks')->nullable();
        $table->timestamps();
        
        // Prevent duplicate entries
        $table->unique(['student_id', 'subject_id', 'term_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marks');
    }
};
