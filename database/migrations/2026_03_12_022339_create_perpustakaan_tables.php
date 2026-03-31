<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Tabel User [cite: 86]
        Schema::create('user', function (Blueprint $table) {
            $table->id('UserID'); // [cite: 87]
            $table->string('Username', 255)->unique(); // [cite: 88]
            $table->string('Password', 255); // [cite: 89]
            $table->string('Email', 255)->unique(); // [cite: 90]
            $table->string('NamaLengkap', 255); // [cite: 90]
            $table->text('Alamat'); // [cite: 90]
            $table->enum('role', ['administrator', 'petugas', 'peminjam'])->default('peminjam'); // [cite: 53]
            $table->timestamps();
        });

        // Tabel Buku [cite: 102]
        Schema::create('buku', function (Blueprint $table) {
            $table->id('BukuID'); // [cite: 103]
            $table->string('Judul', 255); // [cite: 104]
            $table->string('Penulis', 255); // [cite: 105]
            $table->string('Penerbit', 255); // [cite: 105]
            $table->integer('TahunTerbit'); // [cite: 105]
            $table->timestamps();
        });

        // Tabel Kategoribuku [cite: 101]
        Schema::create('kategoribuku', function (Blueprint $table) {
            $table->id('KategoriID');
            $table->string('NamaKategori', 255);
            $table->timestamps();
        });

        // Tabel Relasi Kategori [cite: 97]
        Schema::create('kategoribuku_relasi', function (Blueprint $table) {
            $table->id('KategoriBukuID'); // [cite: 98]
            $table->foreignId('BukuID')->constrained('buku', 'BukuID')->onDelete('cascade'); // [cite: 99]
            $table->foreignId('KategoriID')->constrained('kategoribuku', 'KategoriID')->onDelete('cascade'); // [cite: 100]
            $table->timestamps();
        });

        // Tabel Peminjaman [cite: 79]
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id('PeminjamanID'); // [cite: 80]
            $table->foreignId('UserID')->constrained('user', 'UserID')->onDelete('cascade'); // [cite: 81]
            $table->foreignId('BukuID')->constrained('buku', 'BukuID')->onDelete('cascade'); // [cite: 82]
            $table->date('TanggalPeminjaman'); // [cite: 83]
            $table->date('TanggalPengembalian')->nullable(); // [cite: 84]
            $table->string('StatusPeminjaman', 50); // [cite: 85]
            $table->timestamps();
        });

        // Tabel Ulasanbuku [cite: 91]
        Schema::create('ulasanbuku', function (Blueprint $table) {
            $table->id('UlasanID'); // [cite: 92]
            $table->foreignId('UserID')->constrained('user', 'UserID')->onDelete('cascade'); // [cite: 93]
            $table->foreignId('BukuID')->constrained('buku', 'BukuID')->onDelete('cascade'); // [cite: 94]
            $table->text('Ulasan'); // [cite: 95]
            $table->integer('Rating'); // [cite: 96]
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('ulasanbuku');
        Schema::dropIfExists('peminjaman');
        Schema::dropIfExists('kategoribuku_relasi');
        Schema::dropIfExists('kategoribuku');
        Schema::dropIfExists('buku');
        Schema::dropIfExists('user');
    }
};