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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained();
            $table->string('name', 255);
            $table->string('slug', 255);
            $table->string('catalog', 255);
            $table->text('description')->nullable();
            $table->text('long_description')->nullable();
            $table->text('meta_tags')->nullable();
            $table->text('meta_description')->nullable();
            $table->decimal('price', 10,2)->default(0);
            $table->integer('atlanta_qty')->default(0);
            $table->integer('charlotte_qty')->default(0);
            $table->integer('louisana_qty')->default(0);
            $table->integer('sanantonio_qty')->default(0);
            $table->integer('houston_qty')->default(0);
            $table->integer('dallas_qty')->default(0);
            $table->integer('total_qty')->default(0);
            $table->enum('is_published', ['Yes', 'No'])->default('No');
            $table->softDeletes();
            $table->unique(['name', 'slug', 'deleted_at']);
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
        Schema::dropIfExists('products');
    }
};
