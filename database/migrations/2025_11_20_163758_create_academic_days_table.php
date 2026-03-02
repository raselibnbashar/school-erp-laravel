<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAcademicDaysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('academic_days', function (Blueprint $table) {
            $table->id();
            $table->year('session');
            $table->string('class');
            $table->unsignedBigInteger('exam_term_id');   // NOT auto_increment
            $table->integer('academic_days');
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
        Schema::dropIfExists('academic_days');
    }
}
