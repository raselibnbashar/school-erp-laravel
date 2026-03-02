<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCombinedSubjectFieldsToAcademicsubjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('academicsubjects', function (Blueprint $table) {
            // Add a foreign key to link a subject to its combined parent
            // It will be nullable for subjects that are not combined.
            $table->unsignedBigInteger('combined_subject_id')->nullable()->after('optional_subject');
            $table->foreign('combined_subject_id')->references('id')->on('academicsubjects')->onDelete('set null');

            // Add a boolean flag to easily identify the parent subject in a combined group
            $table->boolean('is_combined_parent')->default(false)->after('combined_subject_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('academicsubjects', function (Blueprint $table) {
            // Drop the foreign key constraint before dropping the column
            $table->dropForeign(['combined_subject_id']);
            $table->dropColumn('combined_subject_id');
            $table->dropColumn('is_combined_parent');
        });
    }
}
