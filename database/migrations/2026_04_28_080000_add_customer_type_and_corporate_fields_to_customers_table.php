<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->enum('customer_type', ['individual', 'corporate'])->default('individual')->after('uuid')->index();
            $table->string('contact_person')->nullable()->after('company_name')->index();
            $table->text('billing_address')->nullable()->after('phone');
            $table->index(['customer_type', 'company_name']);
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropIndex(['customer_type']);
            $table->dropIndex(['contact_person']);
            $table->dropIndex(['customer_type', 'company_name']);
            $table->dropColumn(['customer_type', 'contact_person', 'billing_address']);
        });
    }
};