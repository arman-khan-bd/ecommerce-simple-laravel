<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping_rates', function (Blueprint $table) {
            $table->id();
            $table->string('city_name'); // e.g. Dhaka, Chittagong, Sylhet, etc.
            $table->string('division_name')->nullable(); // e.g. Dhaka, Chittagong, Rajshahi
            $table->decimal('cost', 8, 2)->default(60.00); // ৳60 or $60 rate
            $table->string('estimated_days')->default('2-3 Days');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipping_rates');
    }
};
