<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_statuses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('order_id');
            $table->string('old_status')->nullable();
            $table->string('new_status');
            $table->bigInteger('changed_by')->unsigned()->nullable();
            $table->string('changed_by_type')->nullable();
            $table->text('reason')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->foreign('changed_by')->references('id')->on('users')->onDelete('set null');

            $table->index('order_id');
            $table->index('new_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_statuses');
    }
};
