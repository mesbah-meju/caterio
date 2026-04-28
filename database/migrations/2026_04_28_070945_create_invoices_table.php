<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoicesTable extends Migration
{
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('invoice_number')->unique()->index();
            $table->string('invoice_type')->default('monthly')->index();
            $table->date('period_start')->nullable()->index();
            $table->date('period_end')->nullable()->index();
            $table->unsignedBigInteger('order_id')->nullable()->index();
            $table->unsignedBigInteger('subscription_id')->nullable()->index();
            $table->unsignedBigInteger('customer_id')->index();
            $table->decimal('amount', 12, 2)->default(0)->index();
            $table->decimal('tax', 12, 2)->default(0);
            $table->decimal('amount_paid', 12, 2)->default(0)->index();
            $table->decimal('balance_due', 12, 2)->default(0)->index();
            $table->enum('status', ['draft','issued','partially_paid','paid','overdue','cancelled'])->default('issued')->index();
            $table->timestamp('issued_at')->nullable()->index();
            $table->timestamp('due_at')->nullable()->index();
            $table->timestamp('paid_at')->nullable()->index();
            $table->unsignedBigInteger('generated_by')->nullable()->index();
            $table->json('meta')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('order_id')
                  ->references('id')->on('orders')
                  ->onDelete('set null')
                  ->onUpdate('cascade');

            $table->foreign('subscription_id')
                  ->references('id')->on('subscriptions')
                  ->onDelete('set null')
                  ->onUpdate('cascade');

            $table->foreign('customer_id')
                  ->references('id')->on('customers')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('generated_by')
                ->references('id')->on('users')
                ->onDelete('set null')
                ->onUpdate('cascade');

            $table->unique(['customer_id', 'period_start']);
        });
    }

    public function down()
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
            $table->dropForeign(['subscription_id']);
            $table->dropForeign(['customer_id']);
        });
        Schema::dropIfExists('invoices');
    }
}