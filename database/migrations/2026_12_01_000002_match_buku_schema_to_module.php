<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->dropColumn(['penerbit', 'deskripsi']);
            $table->string('kode', 20)->change();
            $table->string('judul', 150)->change();
            $table->string('penulis', 100)->change();
            $table->string('kategori', 50)->change();
            $table->unsignedSmallInteger('tahun')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->string('penerbit', 120)->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('kode', 30)->change();
            $table->string('judul', 180)->change();
            $table->string('penulis', 120)->change();
            $table->string('kategori', 80)->change();
            $table->unsignedSmallInteger('tahun')->nullable()->change();
        });
    }
};
