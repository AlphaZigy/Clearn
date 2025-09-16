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
        Schema::create('tutorial_definitions', function (Blueprint $table) {
            $table->id();
            $table->string('tutorial_key')->unique();
            $table->string('tutorial_definition')->default(null);
            $table->string('tutorial_description')->default(null);
            $table->string('tutorial_time')->default(null);
            $table->longText('tutorial_document')->default(null);
            $table->string('tutorial_video')->default(null);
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
        Schema::dropIfExists('tutorial_definitions');
    }
};
