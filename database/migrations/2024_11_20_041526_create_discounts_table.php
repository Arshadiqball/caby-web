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
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->integer('vehicle_type_id');
            $table->integer('discount_type_id');
            $table->text('description')->nullable();
            $table->decimal('value', 10, 2);
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('limit');
            $table->integer('per_person');
            $table->integer('daily_limit');
            $table->string('coupon_code')->unique();
            $table->smallInteger('status')->comment('1-Active, 0-Inactive');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discounts');
    }
};
