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
        Schema::create('assesment', function (Blueprint $table) {
             $table->id();
             $table->string('tutorial_keyassesment_title')->default(null);
             $table->string('tutorial_keyassesment_description`')->default(null);
             $table->string('tutorial_keyassesment_time')->default(null);
             $table->string('tutorial_keyassesment_range')->default(null);
             $table->string('tutorial_keyassesment_start')->default(null);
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
        Schema::dropIfExists('assesment');
    }
};
