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
        Schema::table('temp_users', function (Blueprint $table) {
            //
            $table->string("first_name")->nullable();
            $table->string("last_name")->nullable();
            $table->integer("role")->default(3);
            $table->string("user_code")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('temp_users', function (Blueprint $table) {
            //
            $table->dropColumn("first_name");
            $table->dropColumn("last_name");
            $table->dropColumn("role");
            $table->dropColumn("user_code");
        });
    }
};
