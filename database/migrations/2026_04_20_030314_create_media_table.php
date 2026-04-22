<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id('media_id');

            $table->unsignedBigInteger('mahasiswa_id');
            $table->foreign('mahasiswa_id')
                  ->references('mahasiswa_id')
                  ->on('mahasiswa')
                  ->onDelete('cascade');

            $table->unsignedBigInteger('kategori_id');
            $table->foreign('kategori_id')
                  ->references('kategori_id')
                  ->on('kategori')
                  ->onDelete('cascade');

            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('judul_penelitian');
            $table->year('tahun_terbit');
            $table->string('link_media')->nullable();
            $table->string('gambar_cover')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media'); 
    }
};