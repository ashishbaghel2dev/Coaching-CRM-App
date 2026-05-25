<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_fees', function (Blueprint $table) {
            $table->decimal('paid_amount', 10, 2)->default(0)->after('discount');
        });

        DB::table('student_fees')
            ->where('status', 'paid')
            ->update([
                'paid_amount' => DB::raw('amount - COALESCE(discount, 0)'),
            ]);

        Schema::create('student_fee_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_fee_id')->constrained('student_fees')->cascadeOnDelete();
            $table->decimal('amount', 10, 2);
            $table->date('paid_date')->nullable();
            $table->string('payment_type')->nullable();
            $table->string('payment_reference')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_fee_payments');

        Schema::table('student_fees', function (Blueprint $table) {
            $table->dropColumn('paid_amount');
        });
    }
};
