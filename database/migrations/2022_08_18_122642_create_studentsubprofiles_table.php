<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentsubprofilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('studentsubprofiles', function (Blueprint $table) {
            $table->id();
            $table->string('sid')->nullable();
            $table->year('session')->nullable();
            $table->string('class')->nullable();
            $table->string('group')->nullable();
            $table->string('section')->nullable();
            $table->string('shift')->nullable();
            $table->string('roll')->nullable();
            $table->tinyInteger('active')->nullable();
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
        Schema::dropIfExists('studentsubprofiles');
    }
}
