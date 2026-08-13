<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hero_slides', function (Blueprint $table) {
            $table->string('animation_effect')->default('fade')->after('button_url'); // e.g. fade, zoom, slide-up, kenburns
            $table->string('overlay_style')->default('gradient-dark')->after('animation_effect'); // e.g. gradient-dark, overlay-brand, soft-blur, minimal
        });
    }

    public function down(): void
    {
        Schema::table('hero_slides', function (Blueprint $table) {
            $table->dropColumn(['animation_effect', 'overlay_style']);
        });
    }
};
