<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSchoolinfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('schoolinfos', function (Blueprint $table) {
            $table->id();
            $table->string('schoollogo');
            $table->string('schoolname', 100);
            $table->string('schoolphone', 50);
            $table->string('schoolemail', 40);
            $table->string('schoolurl', 40)->nullable();
            $table->string('schooladdress', 200);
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
        Schema::dropIfExists('schoolinfos');
    }
}
