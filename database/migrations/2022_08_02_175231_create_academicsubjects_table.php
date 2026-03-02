<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAcademicsubjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('academicsubjects', function (Blueprint $table) {
            $table->id();
            $table->string('academicyear');
            $table->string('classname');
            $table->string('groupname');
            $table->string('subjectname');
            $table->string('subjectcode');
            $table->string('subjectnative')->nullable();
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
        Schema::dropIfExists('academicsubjects');
    }
}
