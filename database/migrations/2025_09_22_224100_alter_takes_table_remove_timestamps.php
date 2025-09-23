<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('takes', function (Blueprint $table) {
            // Hapus kolom created_at dan updated_at kalau ada
            if (Schema::hasColumn('takes', 'created_at')) {
                $table->dropColumn('created_at');
            }
            if (Schema::hasColumn('takes', 'updated_at')) {
                $table->dropColumn('updated_at');
            $table->unique(['student_id', 'course_id']);
            }

        });
    }

    public function down(): void
    {
        Schema::table('takes', function (Blueprint $table) {
            // Tambahkan kembali timestamps kalau di-rollback
            $table->timestamps();
        });
    }
};
