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
        Schema::create('driver_details', function (Blueprint $table) {
            $table->id();
            $table->integer("user_id");
            $table->integer("vehicle_type_id")->default(0);
            $table->integer("vechicle_make_id")->default(0);
            $table->integer("vehicle_model_id")->default(0);
            $table->text("vehicle_front_view")->nullable();
            $table->text("vehicle_back_view")->nullable();
            $table->text("driving_licence_front_view")->nullable();
            $table->text("driving_licence_back_view")->nullable();
            $table->string("driving_licence_number")->nullable();
            $table->date("driving_licence_expiry_date")->nullable();

            $table->text("rta_permit_front_view")->nullable();
            $table->text("rta_permit_back_view")->nullable();
            $table->string("rta_permit_number")->nullable();
            $table->date("rta_permit_expiry_date")->nullable();

            $table->text("emirates_id_front_view")->nullable();
            $table->text("emirates_id_back_view")->nullable();
            $table->string("emirates_id_number")->nullable();
            $table->date("emirates_id_expiry_date")->nullable();

            $table->text("ownership_certifcate_front_view")->nullable();
            $table->text("ownership_certifcate_back_view")->nullable();
            $table->string("ownership_certifcate_number")->nullable();
            $table->date("ownership_certifcate_expiry_date")->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_details');
    }
};
