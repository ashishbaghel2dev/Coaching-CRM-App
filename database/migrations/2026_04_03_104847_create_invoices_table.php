<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
 Schema::create('invoices', function (Blueprint $table) {
    $table->id();
    $table->integer('invoice_no')->unique();
    $table->unsignedBigInteger('student_id');

    $table->decimal('subtotal', 10, 2)->default(0);
    $table->decimal('discount', 10, 2)->default(0);
    $table->decimal('tax', 10, 2)->default(0);
    $table->decimal('total_amount', 10, 2)->default(0);

    $table->date('invoice_date');
    $table->string('status')->default('unpaid');

    $table->timestamps();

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
        Schema::dropIfExists('invoices');
    }
};
