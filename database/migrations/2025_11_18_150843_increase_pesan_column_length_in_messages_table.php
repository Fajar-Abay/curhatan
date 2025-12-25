<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->text('pesan')->change(); // Ubah dari string ke text
        });
    }

    public function down()
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->string('pesan', 255)->change(); // Kembali ke string jika rollback
        });
    }
};
