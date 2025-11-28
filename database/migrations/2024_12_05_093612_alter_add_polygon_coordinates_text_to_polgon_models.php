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
        Schema::table('polgon_models', function (Blueprint $table) {
            //
            $table->text("polygon_coordinates_enc")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('polgon_models', function (Blueprint $table) {
            //
            $table->dropColumn("polygon_coordinates_enc");
        });
    }
};
