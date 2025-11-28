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
        Schema::table('bookings', function (Blueprint $table) {
            //
            $table->integer("is_rated")->default(0);
            $table->double("overall_rating")->default(0);
            $table->double("driver_rating")->default(0);
            $table->double("refer_friend_rating")->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            //
            $table->dropColumn("is_rated");
            $table->dropColumn("overall_rating");
            $table->dropColumn("driver_rating");
            $table->dropColumn("refer_friend_rating");
        });
    }
};
