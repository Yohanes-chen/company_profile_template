<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_settings', function (Blueprint $table) {
            $table->string('whatsapp_number', 20)->nullable()->after('phone');
            $table->string('whatsapp_message', 300)->nullable()->after('whatsapp_number');
            $table->string('share_image_url')->nullable()->after('hero_image_url');
        });
    }

    public function down(): void
    {
        Schema::table('company_settings', function (Blueprint $table) {
            $table->dropColumn(['whatsapp_number', 'whatsapp_message', 'share_image_url']);
        });
    }
};
