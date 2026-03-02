<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExamResultsTable extends Migration
{
    public function up()
    {
        Schema::create('exam_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('studentadmissions')->onDelete('cascade');
            $table->year('session');
            $table->foreignId('exam_term_id')->constrained('examterms')->onDelete('cascade');
            $table->foreignId('academic_subject_id')->constrained('academicsubjects')->onDelete('cascade');
            $table->decimal('total_marks', 5, 2)->nullable();
            $table->decimal('written_marks', 5, 2)->nullable();
            $table->decimal('mcq_marks', 5, 2)->nullable();
            $table->decimal('practical_marks', 5, 2)->nullable();
            $table->string('grade', 5)->nullable();
            $table->decimal('gpa', 3, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('exam_results');
    }
}
