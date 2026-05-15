<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('role', 'teacher')
            ->orderBy('id')
            ->get()
            ->each(function ($user): void {
                $exists = DB::table('teachers')->where('user_id', $user->id)->exists();

                if ($exists) {
                    return;
                }

                DB::table('teachers')->insert([
                    'user_id' => $user->id,
                    'employee_code' => 'TCH-'.$user->id,
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'can_view_attendance' => true,
                    'can_mark_attendance' => false,
                    'can_view_pending_fees' => false,
                    'is_active' => (bool) $user->status,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
    }

    public function down(): void
    {
        DB::table('teachers')->where('employee_code', 'like', 'TCH-%')->delete();
    }
};
