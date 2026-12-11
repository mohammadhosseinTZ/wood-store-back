<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_infos', function (Blueprint $table) {
            $table->string('instagram')->nullable()->change();
            $table->string('whatsapp')->nullable()->change();
            $table->string('telegram')->nullable()->change();
        });
    }
    
    public function down(): void
    {
        Schema::table('site_infos', function (Blueprint $table) {
            $table->string('instagram')->nullable(false)->change();
            $table->string('whatsapp')->nullable(false)->change();
            $table->string('telegram')->nullable(false)->change();
        });
    }
};
