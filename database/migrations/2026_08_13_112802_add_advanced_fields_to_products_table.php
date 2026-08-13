<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->json('gallery')->nullable()->after('image');
            $table->json('attribute_prices')->nullable()->after('gallery'); // e.g. [{"attribute":"256GB","price":199.99,"gallery_index":0}]
            $table->string('tags')->nullable()->after('attribute_prices'); // Comma separated tags
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['gallery', 'attribute_prices', 'tags']);
        });
    }
};
