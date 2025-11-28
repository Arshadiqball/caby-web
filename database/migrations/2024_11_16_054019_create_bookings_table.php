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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->integer("user_id");
            $table->integer("booking_status")->default(0);
            $table->string("booking_code");
            $table->string("pickup_latitude");
            $table->string("pickup_longitude");
            $table->string("dropoff_latitude");
            $table->string("dropoff_longitude");
            $table->text("pickup_location_name");
            $table->text("dropoff_location_name");
            $table->integer("vehicle_type_id");
            $table->integer("payment_type")->default(0);

            $table->double("base_fare")->default(0);
            $table->double("rta_commssion")->default(0);
            $table->double("rate_per_km")->default(0);
            $table->double("total_km_charge")->default(0);
            $table->double("total_charge")->default(0);
            $table->double("amount_to_pay")->default(0);
            $table->double("wallet_amount_used")->default(0);   
            $table->integer("rate_id")->default(0); 
            $table->double("distance_km")->default(0);
            $table->date("needed_date")->nullable();
            $table->time("need_time")->nullable();
            $table->string("time_needed")->nullable();
            $table->string("currency_code")->nullable();

            $table->text("driver_instructions")->nullable();
            $table->string("friend_name")->nullable();
            $table->string("friend_phone_number")->nullable();

            $table->integer("driver_id")->default(0);

            $table->double("driver_commission")->default(0);
            $table->double("caby_commission")->default(0);
            $table->double("salik")->default(0);
            $table->double("surcharge")->default(0);
            $table->double("city_crossing_fee")->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
