<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEmailToPetugasTable extends Migration
{
    public function up()
    {
        // Hanya tambah kolom jika belum ada
        if (!Schema::hasColumn('petugas', 'email')) {
            Schema::table('petugas', function (Blueprint $table) {
                $table->string('email')->after('nama');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('petugas', 'email')) {
            Schema::table('petugas', function (Blueprint $table) {
                $table->dropColumn('email');
            });
        }
    }
}