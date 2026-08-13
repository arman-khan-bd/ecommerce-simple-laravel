<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('themes', function (Blueprint $table) {
            $table->string('button_color')->default('#4f46e5')->after('accent_color');
            $table->string('font_color')->default('#0f172a')->after('button_color');
            $table->string('font_style')->default('Plus Jakarta Sans')->after('font_color');
            $table->string('bg_color')->default('#f8fafc')->after('font_style');
            $table->string('color_mode')->default('light')->after('bg_color'); // light, dark, system
        });
    }

    public function down(): void
    {
        Schema::table('themes', function (Blueprint $table) {
            $table->dropColumn(['button_color', 'font_color', 'font_style', 'bg_color', 'color_mode']);
        });
    }
};
