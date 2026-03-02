<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExamroutinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('examroutines', function (Blueprint $table) {
            $table->id();
            $table->string('year');
            $table->string('class');
            $table->string('group');
            $table->string('shift');
            $table->string('term');
            $table->string('subject');
            $table->date('date');
            $table->string('starttime');
            $table->string('endtime');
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
        Schema::dropIfExists('examroutines');
    }
}
