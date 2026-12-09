<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('admissions', function (Blueprint $table) {
            $columns = ['whatsapp_number', 'aadhaar_number', 'school_college_name', 'student_photo'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('admissions', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admissions', function (Blueprint $table) {
            $table->string('whatsapp_number')->nullable();
            $table->string('school_college_name')->nullable();
            $table->string('aadhaar_number')->nullable();
            $table->string('student_photo')->nullable();
        });
    }
};
