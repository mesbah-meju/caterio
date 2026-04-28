<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeliveriesTable extends Migration
{
    public function up()
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('order_id')->index();
            $table->unsignedBigInteger('driver_id')->nullable()->index(); // references users table
            $table->string('vehicle_info')->nullable();
            $table->timestamp('pickup_time')->nullable()->index();
            $table->timestamp('estimated_delivery_time')->nullable()->index();
            $table->timestamp('actual_delivery_time')->nullable()->index();
            $table->enum('status', ['pending','pickup','in_transit','delivered','failed','cancelled'])->default('pending')->index();
            $table->json('tracking_info')->nullable();
            $table->json('meta')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('order_id')
                  ->references('id')->on('orders')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('driver_id')
                  ->references('id')->on('users')
                  ->onDelete('set null')
                  ->onUpdate('cascade');

            $table->index(['order_id','driver_id','status']);
        });
    }

    public function down()
    {
        Schema::table('deliveries', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
            $table->dropForeign(['driver_id']);
        });
        Schema::dropIfExists('deliveries');
    }
}