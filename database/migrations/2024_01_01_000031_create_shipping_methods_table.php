<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping_methods', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('type')->default('flat');
            $table->string('carrier')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('estimated_delivery_min')->nullable();
            $table->integer('estimated_delivery_max')->nullable();
            $table->integer('display_order')->default(0);
            $table->softDeletes();
            $table->timestamps();

            $table->index('type');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipping_methods');
    }
};
