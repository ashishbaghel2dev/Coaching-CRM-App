<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_queries', function (Blueprint $table) {
            $table->id();
            $table->enum('program_type', ['coaching', 'computer']);
            $table->enum('query_status', ['pending', 'done', 'not_sure'])->default('pending');
            $table->string('name');
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->foreignId('class_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->string('father_name')->nullable();
            $table->string('school_name')->nullable();
            $table->string('contact_number');
            $table->string('email')->nullable();
            $table->string('course_education')->nullable();
            $table->text('past_tuition_notes')->nullable();
            $table->timestamps();

            $table->index(['program_type', 'query_status']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_queries');
    }
};
