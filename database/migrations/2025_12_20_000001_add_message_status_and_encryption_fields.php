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
        Schema::table('messages', function (Blueprint $table) {
            // Message status: sent, delivered, read
            $table->enum('status', ['sent', 'delivered', 'read'])->default('sent')->after('pesan');
            
            // Encryption fields
            $table->text('encrypted_key')->nullable()->after('status'); // Encrypted symmetric key
            $table->boolean('is_encrypted')->default(false)->after('encrypted_key');
            
            // Delivered timestamp
            $table->timestamp('delivered_at')->nullable()->after('is_encrypted');
            $table->timestamp('read_at')->nullable()->after('delivered_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn(['status', 'encrypted_key', 'is_encrypted', 'delivered_at', 'read_at']);
        });
    }
};
