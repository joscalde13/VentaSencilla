<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name', 150);
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 8, 2);
            $table->decimal('total', 15, 2);
            $table->date('delivery_date');
            $table->time('delivery_time');
            $table->string('delivery_place', 255);
            $table->boolean('delivered')->default(false);
            $table->timestamps();
            $table->index(['delivered', 'delivery_date', 'delivery_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
