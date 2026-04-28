<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('package_menu_item', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('package_id')->index();
            $table->unsignedBigInteger('menu_item_id')->index();
            $table->decimal('quantity', 8, 2)->default(1);
            $table->json('meta')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['package_id','menu_item_id']);

            // $table->foreign('package_id')
            //       ->references('id')->on('packages')
            //       ->onDelete('cascade')
            //       ->onUpdate('cascade');

            // $table->foreign('menu_item_id')
            //       ->references('id')->on('menu_items')
            //       ->onDelete('cascade')
            //       ->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::table('package_menu_item', function (Blueprint $table) {
            $table->dropForeign(['package_id']);
            $table->dropForeign(['menu_item_id']);
        });
        Schema::dropIfExists('package_menu_item');
    }
};