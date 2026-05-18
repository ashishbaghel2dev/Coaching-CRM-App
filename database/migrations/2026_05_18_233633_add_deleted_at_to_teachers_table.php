<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->softDeletes();
            $table->index(['deleted_at', 'is_active'], 'teachers_deleted_active_idx');
        });
    }

    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropIndex('teachers_deleted_active_idx');
            $table->dropSoftDeletes();
        });
    }
};
