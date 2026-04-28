<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('invoice_id')->nullable()->index();
            $table->unsignedBigInteger('order_id')->nullable()->index();
            $table->unsignedBigInteger('customer_id')->index();
            $table->decimal('amount', 12, 2)->default(0)->index();
            $table->enum('method', ['card','bank_transfer','cash','manual'])->default('card')->index();
            $table->enum('status', ['pending','completed','failed','refunded'])->default('pending')->index();
            $table->string('transaction_reference')->nullable()->index();
            $table->timestamp('paid_at')->nullable()->index();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->foreign('invoice_id')
                  ->references('id')->on('invoices')
                  ->onDelete('set null')
                  ->onUpdate('cascade');

            $table->foreign('order_id')
                  ->references('id')->on('orders')
                  ->onDelete('set null')
                  ->onUpdate('cascade');

            $table->foreign('customer_id')
                  ->references('id')->on('customers')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['invoice_id']);
            $table->dropForeign(['order_id']);
            $table->dropForeign(['customer_id']);
        });
        Schema::dropIfExists('payments');
    }
}