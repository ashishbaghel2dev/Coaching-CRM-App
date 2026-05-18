<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->index(['program_type', 'status', 'deleted_at', 'created_at'], 'students_program_status_deleted_created_idx');
            $table->index(['program_type', 'class_id', 'deleted_at'], 'students_program_class_deleted_idx');
            $table->index(['program_type', 'admission_number'], 'students_program_admission_idx');
            $table->index(['program_type', 'student_id'], 'students_program_student_idx');
            $table->index(['program_type', 'first_name'], 'students_program_first_name_idx');
            $table->index(['program_type', 'last_name'], 'students_program_last_name_idx');
            $table->index(['program_type', 'course_name'], 'students_program_course_idx');
        });

        Schema::table('student_fees', function (Blueprint $table) {
            $table->index(['student_id', 'status', 'deleted_at'], 'student_fees_student_status_deleted_idx');
            $table->index(['status', 'fees_of_month', 'deleted_at'], 'student_fees_status_month_deleted_idx');
            $table->index(['fees_of_month', 'deleted_at'], 'student_fees_month_deleted_idx');
            $table->index(['deleted_at', 'id'], 'student_fees_deleted_id_idx');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index(['role', 'status'], 'users_role_status_idx');
        });

        Schema::table('app_notifications', function (Blueprint $table) {
            $table->index(['user_id', 'read_at', 'created_at'], 'app_notifications_user_read_created_idx');
            $table->index(['role', 'read_at', 'created_at'], 'app_notifications_role_read_created_idx');
        });
    }

    public function down(): void
    {
        Schema::table('app_notifications', function (Blueprint $table) {
            $table->dropIndex('app_notifications_user_read_created_idx');
            $table->dropIndex('app_notifications_role_read_created_idx');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_role_status_idx');
        });

        Schema::table('student_fees', function (Blueprint $table) {
            $table->dropIndex('student_fees_student_status_deleted_idx');
            $table->dropIndex('student_fees_status_month_deleted_idx');
            $table->dropIndex('student_fees_month_deleted_idx');
            $table->dropIndex('student_fees_deleted_id_idx');
        });

        Schema::table('students', function (Blueprint $table) {
            $table->dropIndex('students_program_status_deleted_created_idx');
            $table->dropIndex('students_program_class_deleted_idx');
            $table->dropIndex('students_program_admission_idx');
            $table->dropIndex('students_program_student_idx');
            $table->dropIndex('students_program_first_name_idx');
            $table->dropIndex('students_program_last_name_idx');
            $table->dropIndex('students_program_course_idx');
        });
    }
};
