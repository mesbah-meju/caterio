<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('deliveries', function (Blueprint $table) {
            $table->timestamp('assigned_at')->nullable()->after('vehicle_info')->index();
            $table->timestamp('on_the_way_at')->nullable()->after('assigned_at')->index();
            $table->timestamp('delivered_at')->nullable()->after('on_the_way_at')->index();
        });

        DB::statement("ALTER TABLE deliveries MODIFY status ENUM('pending','assigned','on_the_way','delivered') NOT NULL DEFAULT 'pending'");

        Schema::table('deliveries', function (Blueprint $table) {
            $table->unique('order_id');
        });
    }

    public function down(): void
    {
        Schema::table('deliveries', function (Blueprint $table) {
            $table->dropUnique(['order_id']);
            $table->dropColumn(['assigned_at', 'on_the_way_at', 'delivered_at']);
        });

        DB::statement("ALTER TABLE deliveries MODIFY status ENUM('pending','pickup','in_transit','delivered','failed','cancelled') NOT NULL DEFAULT 'pending'");
    }
};