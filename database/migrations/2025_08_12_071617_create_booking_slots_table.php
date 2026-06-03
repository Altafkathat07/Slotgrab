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
        Schema::create('booking_slots', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('business_id');
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->boolean('is_booked')->default(false);
            $table->unsignedBigInteger('booked_by')->nullable();
            $table->timestamps();

            $table->foreign('business_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('booked_by')->references('id')->on('users')->nullOnDelete();
            $table->unique(['business_id', 'date', 'start_time']); // avoid accidental duplicates
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_slots');
    }
};
