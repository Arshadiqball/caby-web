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
        Schema::create('polgon_models', function (Blueprint $table) {
            $table->id();
            $table->string("title")->nullable();
            $table->double("multiplied_value")->default(0);
            $table->text("polygon_coordinates")->nullable();
            $table->integer("status")->default(1);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('polgon_models');
    }
};
