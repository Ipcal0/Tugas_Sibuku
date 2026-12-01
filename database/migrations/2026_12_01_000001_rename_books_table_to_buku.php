<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::rename('books', 'buku');

        Schema::table('buku', function (Blueprint $table) {
            $table->renameColumn('code', 'kode');
            $table->renameColumn('title', 'judul');
            $table->renameColumn('author', 'penulis');
            $table->renameColumn('category', 'kategori');
            $table->renameColumn('publisher', 'penerbit');
            $table->renameColumn('year', 'tahun');
            $table->renameColumn('stock', 'stok');
            $table->renameColumn('description', 'deskripsi');
        });
    }

    public function down(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->renameColumn('kode', 'code');
            $table->renameColumn('judul', 'title');
            $table->renameColumn('penulis', 'author');
            $table->renameColumn('kategori', 'category');
            $table->renameColumn('penerbit', 'publisher');
            $table->renameColumn('tahun', 'year');
            $table->renameColumn('stok', 'stock');
            $table->renameColumn('deskripsi', 'description');
        });

        Schema::rename('buku', 'books');
    }
};
