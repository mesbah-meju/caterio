<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daily_meal_requests', function (Blueprint $table) {
            $table->foreignId('subscription_id')->nullable()->after('uuid')->constrained('subscriptions')->cascadeOnDelete()->cascadeOnUpdate();
            $table->unique(['subscription_id', 'date', 'menu_item_id']);
        });
    }

    public function down(): void
    {
        Schema::table('daily_meal_requests', function (Blueprint $table) {
            $table->dropUnique(['subscription_id', 'date', 'menu_item_id']);
            $table->dropConstrainedForeignId('subscription_id');
        });
    }
};