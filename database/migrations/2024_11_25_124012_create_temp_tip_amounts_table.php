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
        Schema::create('temp_tip_amounts', function (Blueprint $table) {
            $table->id();
            $table->integer("booking_id");
            $table->integer("driver_id");
            $table->integer("user_id");
            $table->integer("payment_type");
            $table->double("tip_amount")->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temp_tip_amounts');
    }
};
