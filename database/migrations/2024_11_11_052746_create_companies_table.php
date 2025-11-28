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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string( "company_name");
            $table->string("contact_person")->nullable();
            $table->string("document_frond_view")->nullable();
            $table->string("document_back_view")->nullable();
            $table->string("document_number")->nullable();
            $table->date('expiry_date')->nullable();

            $table->string("account_number")->nullable();
            $table->string("bank_name")->nullable();
            $table->string("swift_code")->nullable();
            $table->string("iban_code")->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
