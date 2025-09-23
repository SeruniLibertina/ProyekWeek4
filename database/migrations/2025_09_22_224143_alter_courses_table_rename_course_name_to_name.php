<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Ubah nama kolom course_name → name
            $table->renameColumn('course_name', 'name');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Rollback: kembalikan ke course_name
            $table->renameColumn('name', 'course_name');
        });
    }
};
