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
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pengirim_id')->nullable();
            $table->unsignedBigInteger('penerima_id')->nullable();
            $table->string("pesan");
             $table->boolean('read')->default(false);
            $table->timestamps();

            $table->foreign('penerima_id')
              ->references('id')
              ->on('users')
              ->onDelete('set null');
            $table->foreign('pengirim_id')
              ->references('id')
              ->on('users')
              ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
