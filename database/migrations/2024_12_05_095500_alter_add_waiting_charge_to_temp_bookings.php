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
        //
        Schema::table('temp_bookings', function (Blueprint $table) {
            //
            $table->double("waiting_charge_per_min")->default(0);
            $table->double("waiting_charge")->default(0);
            $table->double("caby_commission")->default(0);
        });
        Schema::table('bookings', function (Blueprint $table) {
            //
            $table->double("waiting_charge_per_min")->default(0);
            $table->double("waiting_charge")->default(0);
            $table->double("caby_commision_amount")->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
        Schema::table('temp_bookings', function (Blueprint $table) {
            //
            $table->dropColumn("waiting_charge_per_min");
            $table->dropColumn("waiting_charge");
            $table->dropColumn("caby_commission");
        });
        Schema::table('bookings', function (Blueprint $table) {
            //
            $table->dropColumn("waiting_charge_per_min");
            $table->dropColumn("waiting_charge");
            $table->dropColumn("caby_commision_amount");
        });
    }
};
