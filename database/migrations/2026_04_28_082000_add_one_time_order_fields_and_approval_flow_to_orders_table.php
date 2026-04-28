<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedInteger('quantity')->default(1)->after('package_id');
            $table->date('event_date')->nullable()->after('quantity')->index();
            $table->timestamp('approved_at')->nullable()->after('placed_at')->index();
            $table->timestamp('delivered_at')->nullable()->after('approved_at')->index();
        });

        DB::statement("ALTER TABLE orders MODIFY status ENUM('pending','approved','delivered','cancelled') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE orders MODIFY status ENUM('pending','confirmed','preparing','dispatching','delivered','cancelled') NOT NULL DEFAULT 'pending'");

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['quantity', 'event_date', 'approved_at', 'delivered_at']);
        });
    }
};