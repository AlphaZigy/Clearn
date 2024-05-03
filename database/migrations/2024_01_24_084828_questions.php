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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->string('qtn');
            $table->string('qtn_answer1'); 
            $table->string('qtn_answer2'); 
            $table->string('qtn_answer3'); 
            $table->string('qtn_answer4'); 
            $table->string('qtn_correct_answer'); 
            $table->string('qtn_order'); 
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
        Schema::dropIfExists('questions');
    }
};
