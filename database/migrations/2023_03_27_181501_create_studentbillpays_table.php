<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentbillpaysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('studentbillpays', function (Blueprint $table) {
            $table->id();
            $table->string('sid');
            $table->year('session');
            $table->string('class');
            $table->string('section');
            $table->string('group');
            $table->string('billname');
            $table->string('voucherno');
            $table->string('billmonth');
            $table->string('billamount');
            $table->string('discount');
            $table->string('givenamount');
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
        Schema::dropIfExists('studentbillpays');
    }
}
