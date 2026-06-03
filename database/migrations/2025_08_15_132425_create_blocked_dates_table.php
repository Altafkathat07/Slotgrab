<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  // database/migrations/xxxx_xx_xx_xxxxxx_create_blocked_dates_table.php
 public function up(): void
    {
        Schema::create('blocked_dates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained('users')->onDelete('cascade');
            $table->date('date');
            $table->timestamps();

            $table->unique(['business_id', 'date']); // Ek business ek date ko ek hi baar block kar sakta hai
        });
    }
   
    public function down(): void
    {
        Schema::dropIfExists('blocked_dates');
    }
};
