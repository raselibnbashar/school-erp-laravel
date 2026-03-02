<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentadmissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('studentadmissions', function (Blueprint $table) {

            /* begin::Academic Admission Information */
            $table->id();
            $table->string('studentimage')->nullable();
            $table->string('uniqueid')->nullable();
            $table->year('session')->nullable();
            $table->string('class')->nullable();
            $table->string('group')->nullable();
            $table->string('section')->nullable();
            $table->string('shift')->nullable();
            $table->date('admissiondate')->nullable();
            /* end::Academic Admission Information */

            /* begin::Student Personal Information */
            $table->string('nameen')->nullable();
            $table->string('namebn')->nullable();
            $table->date('dob')->nullable();
            $table->string('brn')->nullable();
            $table->string('distbirth')->nullable();
            $table->string('religion')->nullable();
            $table->string('gender')->nullable();
            $table->string('studentnationality')->nullable();
            $table->string('bloodgroup')->nullable();
            $table->string('disabilities')->nullable();
            $table->string('istribal')->nullable();
            $table->string('isorphan')->nullable();
            /* end::Student Personal Information */

            /* begin::Student Present Address */
            $table->string('presentvillage')->nullable();
            $table->string('presentroad')->nullable();
            $table->string('presentpo')->nullable();
            $table->string('presentpc')->nullable();
            $table->string('presentps')->nullable();
            $table->string('presentdist')->nullable();
            /* end::Student Present Address */

            /* begin::Student Permanent Address */
            $table->string('permanentvillage')->nullable();
            $table->string('permanentroad')->nullable();
            $table->string('permanentpo')->nullable();
            $table->string('permanentpc')->nullable();
            $table->string('permanentps')->nullable();
            $table->string('permanentdist')->nullable();
            /* end::Student Permanent Address */


            /* begin::Parental Information (Father) */
            $table->string('fathernameen')->nullable();
            $table->string('fathernamebn')->nullable();
            $table->string('fathermobile')->nullable();
            $table->string('fatheredu')->nullable();
            $table->string('fathernid')->nullable();
            $table->string('fathernationality')->nullable();
            $table->string('fatherprofession')->nullable();
            $table->string('fatherincome')->nullable();
            /* end::Parental Information (Father) */

            /* begin::Parental Information (Mother) */
            $table->string('mothernameen')->nullable();
            $table->string('mothernamebn')->nullable();
            $table->string('mothermobile')->nullable();
            $table->string('motheredu')->nullable();
            $table->string('mothernid')->nullable();
            $table->string('mothernationality')->nullable();
            $table->string('motherprofession')->nullable();
            $table->string('motherincome')->nullable();
            /* end::Parental Information (Mother) */

            /* begin::Guardian Information */
            $table->string('guardianname')->nullable();
            $table->string('relation')->nullable();
            $table->string('guardianmobile')->nullable();
            $table->string('guardiannid')->nullable();
            $table->string('guardiannationality')->nullable();
            $table->string('guardianprof')->nullable();
            /* end::Guardian Information */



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
        Schema::dropIfExists('studentadmissions');
    }
}
