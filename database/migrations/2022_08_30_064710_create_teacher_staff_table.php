<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTeacherStaffTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('teacher_staff', function (Blueprint $table) {
            $table->id();
            $table->integer('frontserial')->nullable();
            $table->string('image')->nullable();
            $table->string('signature')->nullable();
            $table->string('name')->nullable();
            $table->string('mobile')->nullable();
            $table->string('designation')->nullable();
            $table->string('gender')->nullable();
            $table->date('dob')->nullable();
            $table->string('periodstart', 10)->nullable();
            $table->string('periodend', 10)->nullable();
            $table->string('faculty')->nullable();
            $table->string('mpo')->nullable();
            $table->tinyInteger('timestatus')->nullable();
            $table->string('shift')->nullable();
            $table->tinyInteger('active')->nullable();
            $table->string('shiftstart')->nullable();
            $table->string('shiftend')->nullable();
            $table->string('about')->nullable();
            $table->string('father')->nullable();
            $table->string('mother')->nullable();
            $table->string('maritalstatus')->nullable();
            $table->string('spouse')->nullable();
            $table->string('bloodgroup')->nullable();
            $table->string('nationality')->nullable();
            $table->string('nid')->nullable();
            $table->string('email')->nullable();
            $table->string('religion')->nullable();
            $table->string('address')->nullable();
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
        Schema::dropIfExists('teacher_staff');
    }
}
