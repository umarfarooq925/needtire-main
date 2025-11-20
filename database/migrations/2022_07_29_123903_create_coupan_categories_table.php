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
        Schema::create('coupan_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained();
            $table->string('coupan_name')->nullable();
            $table->string('coupan_image')->nullable();
            $table->integer('coupan_discount_price')->nullable();
            $table->boolean('status')->comment('1=Active, 0=DeActive')->default(1);
            $table->softDeletes();
            $table->unique(['coupan_name', 'deleted_at']);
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
        Schema::dropIfExists('coupan_categories');
    }
};
