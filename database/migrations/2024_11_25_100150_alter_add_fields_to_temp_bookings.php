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
        Schema::table('temp_bookings', function (Blueprint $table) {
            //
            $table->string("coupon_code")->nullable();
            $table->integer("coupon_id")->default(0);
            $table->double("coupon_discount")->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('temp_bookings', function (Blueprint $table) {
            //
            $table->dropColumn("coupon_code");
            $table->dropColumn("coupon_id");
            $table->dropColumn("coupon_discount");
        });
    }
};
