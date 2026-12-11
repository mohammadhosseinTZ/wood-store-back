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
        Schema::create('site_infos', function (Blueprint $table) {
            $table->id();

            $table->string("site_name");
            $table->string("address");

            $table->string("phone_number_one");
            $table->string("phone_number_two")->nullable();
            $table->string("phone_number_three")->nullable();

            $table->string("instagram");
            $table->string("whatsapp");
            $table->string("telegram");

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_infos');
    }
};
