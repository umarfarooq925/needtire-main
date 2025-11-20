<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_ware_house_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained();
            $table->decimal('wOne',10, 2)->default(0);
            $table->decimal('wTwo',10, 2)->default(0);
            $table->decimal('wThree',10, 2)->default(0);
            $table->decimal('wFour',10, 2)->default(0);
            $table->decimal('wFive',10, 2)->default(0);
            $table->decimal('wSix',10, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_ware_house_stocks');
    }
};
