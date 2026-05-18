<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->index(['teacher_type', 'is_active', 'created_at'], 'teachers_type_active_created_idx');
            $table->index(['name'], 'teachers_name_idx');
            $table->index(['phone'], 'teachers_phone_idx');
        });
    }

    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropIndex('teachers_type_active_created_idx');
            $table->dropIndex('teachers_name_idx');
            $table->dropIndex('teachers_phone_idx');
        });
    }
};
