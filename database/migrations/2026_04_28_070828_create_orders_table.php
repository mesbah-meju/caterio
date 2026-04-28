<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('customer_id')->index();
            $table->unsignedBigInteger('placed_by')->nullable()->index();
            $table->unsignedBigInteger('package_id')->nullable()->index();
            $table->decimal('subtotal', 10, 2)->default(0)->index();
            $table->decimal('tax', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0)->index();
            $table->enum('status', ['pending','confirmed','preparing','dispatching','delivered','cancelled'])->default('pending')->index();
            $table->enum('payment_status', ['unpaid','pending','paid','refunded'])->default('unpaid')->index();
            $table->timestamp('placed_at')->nullable()->index();
            $table->timestamp('scheduled_for')->nullable()->index();
            $table->json('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('customer_id')
                  ->references('id')->on('customers')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('placed_by')
                  ->references('id')->on('users')
                  ->onDelete('set null')
                  ->onUpdate('cascade');

            $table->foreign('package_id')
                  ->references('id')->on('packages')
                  ->onDelete('set null')
                  ->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropForeign(['placed_by']);
            $table->dropForeign(['package_id']);
        });
        Schema::dropIfExists('orders');
    }
}