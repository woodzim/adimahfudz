<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            // Hapus kolom 'is_active', 'tags'
            $table->dropColumn(['is_active', 'tags']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('galleries', function (Blueprint $table) {
            // Tambahkan kembali kolom jika migrasi di-rollback
            $table->json('tags')->nullable();
            $table->boolean('is_active')->default(true);
        });
    }
};