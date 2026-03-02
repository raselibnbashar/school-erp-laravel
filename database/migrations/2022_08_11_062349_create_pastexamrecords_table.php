<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePastexamrecordsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pastexamrecords', function (Blueprint $table) {
            $table->id();

            $table->integer('sid')->nullable();

            /* begin::PSC Exam Record */
            $table->string('exampsc')->nullable();
            $table->string('examinstpsc')->nullable();
            $table->string('pscreg')->nullable();
            $table->string('pscroll')->nullable();
            $table->string('pscgpa')->nullable();
            $table->string('pscgrade')->nullable();
            $table->string('pscyear')->nullable();
            $table->string('pscboard')->nullable();
            /* end::PSC Exam Record */

            /* begin::JSC Exam Record */
            $table->string('examjsc')->nullable();
            $table->string('examinstjsc')->nullable();
            $table->string('jscreg')->nullable();
            $table->string('jscroll')->nullable();
            $table->string('jscgpa')->nullable();
            $table->string('jscgrade')->nullable();
            $table->string('jscyear')->nullable();
            $table->string('jscboard')->nullable();
            /* end::JSC Exam Record */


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
        Schema::dropIfExists('pastexamrecords');
    }
}
