<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('product_id')->unsigned();
            $table->string('image');
            $table->string('thumbnail')->nullable();
            $table->bigInteger('variant_id')->unsigned()->nullable();
            $table->boolean('is_default')->default(false);
            $table->integer('display_order')->default(0);
            $table->string('alt_text')->nullable();
            $table->string('title')->nullable();
            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');

            $table->index('product_id');
            $table->index('variant_id');
            $table->index('is_default');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};
