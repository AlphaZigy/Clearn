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
    public function up(){
         Schema::create('goals', function (Blueprint $table) {
             $table->id();
            $table->string('user_reg_number')->foreignId('registration_number')->constrained();
            $table->string('proficiency')->default(null);
            $table->longText('objectives')->default(null);
            $table->string('studytime')->default(null);
            $table->string('preferredtime')->default(null);
            $table->string('datestarted')->default(null);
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
        Schema::dropIfExists('goal');
    }
};
