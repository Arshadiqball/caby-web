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
        Schema::create('rates', function (Blueprint $table) {
            $table->id();
            $table->integer("vehicle_type_id");
            $table->string("period_name")->nullable();
            $table->time("start_time")->nullable();
            $table->time("end_time")->nullable();
            $table->double("base_fare")->default(0);
            $table->double("waiting_charge_per_min")->default(0);
            $table->double("commission")->default(0);
            $table->double("rta_commission")->default(0);
            $table->double("hourly_payment")->default(0);
            $table->double("rate_per_km")->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rates');
    }
};
