<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDailyMealRequestsTable extends Migration
{
    public function up()
    {
        Schema::create('daily_meal_requests', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('customer_id')->index();
            $table->date('date')->index();
            $table->enum('meal_type', ['breakfast','lunch','dinner','snack'])->default('lunch')->index();
            $table->unsignedBigInteger('menu_item_id')->nullable()->index();
            $table->unsignedInteger('quantity')->default(1);
            $table->enum('status', ['requested','confirmed','cancelled','fulfilled'])->default('requested')->index();
            $table->json('notes')->nullable();
            $table->timestamps();

            // $table->foreign('customer_id')
            //       ->references('id')->on('customers')
            //       ->onDelete('cascade')
            //       ->onUpdate('cascade');

            // $table->foreign('menu_item_id')
            //       ->references('id')->on('menu_items')
            //       ->onDelete('set null')
            //       ->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::table('daily_meal_requests', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropForeign(['menu_item_id']);
        });
        Schema::dropIfExists('daily_meal_requests');
    }
}