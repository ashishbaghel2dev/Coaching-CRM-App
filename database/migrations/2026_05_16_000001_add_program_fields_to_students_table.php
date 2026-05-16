<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->enum('program_type', ['coaching', 'computer'])->default('coaching')->after('status');
            $table->string('course_name')->nullable()->after('school_name');
            $table->string('course_duration')->nullable()->after('course_name');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['program_type', 'course_name', 'course_duration']);
        });
    }
};
