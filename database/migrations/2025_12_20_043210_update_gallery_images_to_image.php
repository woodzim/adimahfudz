<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('galleries', function (Blueprint $table) {
            // Hapus kolom images jika masih ada
            if (Schema::hasColumn('galleries', 'images')) {
                $table->dropColumn('images');
            }
            
            // Tambahkan kolom image jika belum ada
            if (!Schema::hasColumn('galleries', 'image')) {
                $table->string('image')->nullable()->after('description');
            }
            
            // Tambahkan kolom description jika belum ada
            if (!Schema::hasColumn('galleries', 'description')) {
                $table->text('description')->nullable()->after('title');
            }
        });
    }

    public function down()
    {
        Schema::table('galleries', function (Blueprint $table) {
            // Kembalikan ke keadaan semula jika diperlukan
            if (Schema::hasColumn('galleries', 'image')) {
                $table->dropColumn('image');
            }
            
            if (!Schema::hasColumn('galleries', 'images')) {
                $table->json('images')->nullable();
            }
            
            if (Schema::hasColumn('galleries', 'description')) {
                $table->dropColumn('description');
            }
        });
    }
};