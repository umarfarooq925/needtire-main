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
        Schema::create('dropshippers', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('dob')->nullable();
            $table->string('comp_name')->nullable();
            $table->text('st_address');
            $table->string('city');
            $table->string('post_code');
            $table->string('state_province');
            $table->string('country');
            $table->string('number');
            $table->string('find_us');
            $table->string('fax_number')->nullable();
            $table->string('email')->unique();
            $table->text('info');
            $table->integer('status')->default(0);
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
        Schema::dropIfExists('dropshippers');
    }
};
