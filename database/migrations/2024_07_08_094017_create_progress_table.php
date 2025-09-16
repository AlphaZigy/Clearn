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
        Schema::create('progress', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number')->constrained('users')->onDelete('cascade')->unique('registration_number');
            $table->decimal('quiz_progress', 6, 2);
            $table->decimal('video_progress', 6, 2);
            $table->decimal('notes_progress', 6, 2);
            $table->decimal('info_seeking_progress', 6, 2);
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
        Schema::dropIfExists('progress');
    }
};
