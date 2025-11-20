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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('company_name');
            $table->string('country');
            $table->string('city');
            $table->string('postal_code');
            // $table->string('state_province');
            $table->string('number');
            $table->string('card_no');
            $table->string('cvv');
            $table->timestamp('expiry_date');
            $table->string('email');
            $table->string('st_address');
            $table->tinyInteger('status')->default('0');
            $table->string('message')->nullable();
            $table->string('order_no');
            $table->string('shiping_method')->nullable();
            $table->string('tracking_no')->nullable();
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
        Schema::dropIfExists('orders');
    }
};
