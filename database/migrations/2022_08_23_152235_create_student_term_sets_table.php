<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentTermSetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('student_term_sets', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('sid')->nullable();
            $table->year('session')->nullable();
            $table->string('term')->nullable();
            $table->string('class')->nullable();
            $table->string('classroll')->nullable();
            $table->string('subject')->nullable();
            $table->string('group')->nullable();
            $table->string('section')->nullable();
            $table->string('shift')->nullable();
            $table->double('subjective')->nullable();
            $table->double('multiple')->nullable();
            $table->double('practical')->nullable();
            $table->double('assessment')->nullable();
            $table->double('totalmark')->nullable();
            $table->string('gpa')->nullable();
            $table->string('grade')->nullable();
            $table->integer('examstatus')->nullable();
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
        Schema::dropIfExists('student_term_sets');
    }
}
