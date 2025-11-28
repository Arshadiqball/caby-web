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
            $table->double("sur_charge")->default(0);
        });
        Schema::table('bookings', function (Blueprint $table) {
            //
            $table->double("sur_charge")->default(0);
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
            $table->dropColumn("sur_charge");
        });
        Schema::table('bookings', function (Blueprint $table) {
            //
            $table->dropColumn("sur_charge");
        });
    }
};
