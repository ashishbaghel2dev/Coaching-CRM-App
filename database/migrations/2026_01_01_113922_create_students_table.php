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
       Schema::create('students', function (Blueprint $table) {
            $table->id();

            // Academic & Admission Details
            $table->string('academic_year');
            $table->string('admission_number')->unique();
            $table->string('student_id')->unique();
            $table->date('admission_date');

            // Status
            $table->enum('status', ['active', 'inactive'])->default('active');

            // Personal Details
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->enum('gender', ['male', 'female', 'other']);
            $table->date('date_of_birth');
            $table->string('religion')->nullable();
            $table->string('category')->nullable();

            // Contact Details
            $table->string('contact_number');
            $table->string('email')->nullable();

            // Parent Details
            $table->string('father_name');
            $table->string('father_number')->nullable();
            $table->string('mother_name');
            $table->string('mother_number')->nullable();

            // Foreign Keys
            $table->foreignId('class_id')
                  ->constrained('classes')
                  ->cascadeOnDelete();

            $table->foreignId('section_id')
                  ->constrained('sections')
                  ->cascadeOnDelete();

            $table->string('address')->nullable();

            // School Info
            $table->string('school_name');

            // Notes
            $table->text('notes')->nullable();

            // Login Credentials
            $table->string('username')->unique();
            $table->string('password');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
