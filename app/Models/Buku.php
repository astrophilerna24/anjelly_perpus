<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';
    protected $primaryKey = 'BukuID';

    // 1. Tambahkan KategoriID di sini biar bisa input data
    protected $fillable = ['Judul', 'Penulis', 'Penerbit', 'TahunTerbit', 'KategoriID', 'Cover'];

    // 2. Tambahkan fungsi ini supaya error "Call to undefined relationship" hilang
    public function kategori()
    {
        return $this->belongsTo(KategoriBuku::class, 'KategoriID', 'KategoriID');
    }
}