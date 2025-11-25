<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // 1. Buat tabel reports
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_profile_id')->constrained('user_profiles')->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->string('location');
            $table->string('address');
            $table->string('image')->nullable();
            $table->string('category');
            $table->enum('status', ['menunggu', 'selesai'])->default('menunggu');
            $table->timestamps();
        });

        // 2. Update data existing (jika ada) - ini akan berjalan setelah tabel dibuat
        // Note: Ini diasumsikan bahwa data reports sudah ada di tabel lama
        // Jika ini adalah migrasi baru, bagian ini bisa dihapus
        DB::statement('
            UPDATE reports r 
            JOIN user_profiles up ON r.user_id = up.user_id 
            SET r.user_profile_id = up.id 
            WHERE r.user_profile_id IS NULL
        ');

        // 3. Hapus reports yang tidak memiliki user_profile (orphaned data)
        DB::table('reports')->whereNull('user_profile_id')->delete();
    }

    public function down()
    {
        Schema::dropIfExists('reports');
    }
};