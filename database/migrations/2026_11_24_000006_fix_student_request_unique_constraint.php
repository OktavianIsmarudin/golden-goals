<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_mentor_requests', function (Blueprint $table) {
            $table->index(['student_id'], 'student_requests_student_index');
            $table->dropUnique('student_mentor_requests_student_id_intake_day_status_unique');
            $table->unique(['student_id', 'course_id', 'status'], 'student_course_status_unique');
        });
    }

    public function down(): void
    {
        Schema::table('student_mentor_requests', function (Blueprint $table) {
            $table->dropUnique('student_course_status_unique');
            $table->unique(['student_id', 'intake_day', 'status'], 'student_mentor_requests_student_id_intake_day_status_unique');
        });
    }
};
