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
       Schema::create('student_fees', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('student_id');   // FK from students
            $table->string('fees_group');                // Tuition, Transport, etc
            $table->string('fees_type');                 // Monthly / Yearly / One-time

            $table->decimal('amount', 10, 2);
            $table->decimal('discount', 10, 2)->nullable();

            $table->date('paid_date')->nullable();       // Payment date
            $table->string('fees_of_month')->nullable(); // Jan-2026 etc

            $table->string('payment_type');              // Cash, UPI, Bank, Card
            $table->string('payment_reference')->nullable();

            $table->text('notes')->nullable();

            $table->enum('status', ['paid', 'unpaid', 'partial'])
                  ->default('unpaid');

            $table->string('last_paid')->nullable();     // text like "Paid till March"

            $table->timestamps();

            // Optional foreign key
            $table->foreign('student_id')
                  ->references('id')
                  ->on('students')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_fees');
    }
};
