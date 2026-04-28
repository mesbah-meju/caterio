<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete()->cascadeOnUpdate();
            $table->morphs('sourceable');
            $table->string('description');
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0)->index();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->unique(['invoice_id', 'sourceable_type', 'sourceable_id', 'description'], 'invoice_lines_unique_source_description');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_lines');
    }
};