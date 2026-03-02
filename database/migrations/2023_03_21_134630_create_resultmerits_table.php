<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResultmeritsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('resultmerits', function (Blueprint $table) {
            $table->id();
            $table->string('sid');
            $table->string('session');
            $table->string('class');
            $table->string('termname');
            $table->string('avgresult');
            $table->string('classmerit');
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
        Schema::dropIfExists('resultmerits');
    }
}
