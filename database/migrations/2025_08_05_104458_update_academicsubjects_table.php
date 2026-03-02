<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateAcademicsubjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('academicsubjects', function (Blueprint $table) {
            $table->boolean('optional_subject')->default(0)->after('subjectnative');
            $table->decimal('total_mark', 5, 2)->nullable()->after('optional_subject');
            $table->decimal('written_pass_mark', 5, 2)->nullable()->after('total_mark');
            $table->decimal('mcq_pass_mark', 5, 2)->nullable()->after('written_pass_mark');
            $table->decimal('practical_pass_mark', 5, 2)->nullable()->after('mcq_pass_mark');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('academicsubjects', function (Blueprint $table) {
            $table->dropColumn([
                'optional_subject',
                'total_mark',
                'written_pass_mark',
                'mcq_pass_mark',
                'practical_pass_mark',
            ]);
        });
    }
}
