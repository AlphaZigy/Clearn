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
        Schema::create('tutorials', function (Blueprint $table) {
            $table->id();
            $table->string('user_reg_number')->unique()->default(null);
            $table->string('tutorial_1')->default(null);
            $table->string('tutorial_2')->default(null);
            $table->string('tutorial_3')->default(null);
            $table->string('tutorial_4')->default(null);
            $table->string('tutorial_5')->default(null);
            $table->string('tutorial_6')->default(null);
            $table->string('tutorial_7')->default(null);
            $table->string('tutorial_8')->default(null);
            $table->string('tutorial_9')->default(null);
            $table->string('tutorial_10')->default(null);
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
        Schema::dropIfExists('tutorials');
    }
};
