<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->boolean('rapport_quotidien_actif')->default(false);
            $table->string('rapport_email_dest')->nullable();
            $table->string('rapport_whatsapp_dest')->nullable();
            $table->string('rapport_canal')->default('EMAIL'); // EMAIL, WHATSAPP, BOTH
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'rapport_quotidien_actif',
                'rapport_email_dest',
                'rapport_whatsapp_dest',
                'rapport_canal',
            ]);
        });
    }
};
