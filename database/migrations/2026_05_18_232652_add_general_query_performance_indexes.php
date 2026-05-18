<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->index(['date', 'status'], 'attendances_date_status_idx');
            $table->index(['student_id', 'date', 'status'], 'attendances_student_date_status_idx');
        });

        Schema::table('student_fees', function (Blueprint $table) {
            $table->index(['status', 'paid_date'], 'student_fees_status_paid_date_idx');
            $table->index(['status', 'created_at'], 'student_fees_status_created_idx');
        });

        Schema::table('timetables', function (Blueprint $table) {
            $table->index(['day', 'time_slot_id'], 'timetables_day_time_slot_idx');
            $table->index(['teacher_id', 'day'], 'timetables_teacher_day_idx');
        });

        Schema::table('student_timetable', function (Blueprint $table) {
            $table->index(['student_id', 'timetable_id'], 'student_timetable_student_timetable_idx');
            $table->index(['timetable_id', 'student_id'], 'student_timetable_timetable_student_idx');
        });
    }

    public function down(): void
    {
        Schema::table('student_timetable', function (Blueprint $table) {
            $table->dropIndex('student_timetable_timetable_student_idx');
            $table->dropIndex('student_timetable_student_timetable_idx');
        });

        Schema::table('timetables', function (Blueprint $table) {
            $table->dropIndex('timetables_day_time_slot_idx');
            $table->dropIndex('timetables_teacher_day_idx');
        });

        Schema::table('student_fees', function (Blueprint $table) {
            $table->dropIndex('student_fees_status_paid_date_idx');
            $table->dropIndex('student_fees_status_created_idx');
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex('attendances_date_status_idx');
            $table->dropIndex('attendances_student_date_status_idx');
        });
    }
};
