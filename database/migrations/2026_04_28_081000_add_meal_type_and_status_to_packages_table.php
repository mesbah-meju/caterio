<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->enum('meal_type', ['breakfast', 'lunch', 'dinner', 'snack'])->default('lunch')->after('price')->index();
            $table->enum('status', ['active', 'inactive'])->default('active')->after('meal_type')->index();
        });
    }

    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropIndex(['meal_type']);
            $table->dropIndex(['status']);
            $table->dropColumn(['meal_type', 'status']);
        });
    }
};