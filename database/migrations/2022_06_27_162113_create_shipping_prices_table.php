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
        Schema::create('shipping_prices', function (Blueprint $table) {
            $table->id();
            $table->string('product_description')->nullable();
            $table->string('width')->nullable();
            $table->string('ratio')->nullable();
            $table->string('rim')->nullable();
            $table->string('tire_width')->nullable();
            $table->string('height')->nullable();
            $table->string('weight_LBS')->nullable();
            $table->string('price')->nullable();
            $table->string('freight')->nullable();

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
        Schema::dropIfExists('shipping_prices');
    }
};
