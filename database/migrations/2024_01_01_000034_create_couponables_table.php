<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('couponables', function (Blueprint $table) {
            $table->bigInteger('coupon_id')->unsigned();
            $table->string('couponable_type');
            $table->bigInteger('couponable_id')->unsigned();

            $table->foreign('coupon_id')->references('id')->on('coupons')->onDelete('cascade');

            $table->index(['couponable_type', 'couponable_id']);
            $table->index('coupon_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('couponables');
    }
};
