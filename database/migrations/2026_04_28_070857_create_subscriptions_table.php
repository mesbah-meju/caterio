<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubscriptionsTable extends Migration
{
    public function up()
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('customer_id')->index();
            $table->unsignedBigInteger('package_id')->index();
            $table->date('start_date')->index();
            $table->date('end_date')->nullable()->index();
            $table->enum('status', ['active','paused','cancelled','expired'])->default('active')->index();
            $table->enum('billing_cycle', ['daily','weekly','monthly','yearly'])->default('monthly');
            $table->decimal('price', 10, 2)->default(0);
            $table->date('next_billing_date')->nullable()->index();
            $table->json('meta')->nullable();
            $table->timestamp('paused_at')->nullable()->index();
            $table->timestamp('resumed_at')->nullable()->index();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('customer_id')
                  ->references('id')->on('customers')
                  ->onDelete('cascade')
                  ->onUpdate('cascade');

            $table->foreign('package_id')
                  ->references('id')->on('packages')
                  ->onDelete('restrict')
                  ->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropForeign(['package_id']);
        });
        Schema::dropIfExists('subscriptions');
    }
}