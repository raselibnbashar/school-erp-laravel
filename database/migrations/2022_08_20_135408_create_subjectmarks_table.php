<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubjectmarksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('subjectmarks', function (Blueprint $table) {
            $table->id();
            $table->year('session');
            $table->string('term');
            $table->string('class');
            $table->string('subject');
            $table->string('subjectmark');
            $table->string('subjectpassmark');
            $table->string('objectivemark');
            $table->string('objectivepassmark');
            $table->string('practicalmark');
            $table->string('practicalpassmark');
            $table->string('assesmentmark');
            $table->string('assesmentpassmark');
            $table->string('totalmark');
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
        Schema::dropIfExists('subjectmarks');
    }
}
