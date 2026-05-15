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
       Schema::create('timetables', function (Blueprint $table) {
    $table->id();
    $table->string('subject');
    $table->string('teacher')->nullable();
    $table->string('day'); // Monday, Tuesday
    $table->unsignedBigInteger('time_slot_id');
    $table->timestamps();

    $table->foreign('time_slot_id')->references('id')->on('time_slots')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timetables');
    }
};
