<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UlasanBuku extends Model
{
    protected $table = 'ulasanbuku';
    protected $primaryKey = 'UlasanID';
    
    // Pastikan ini diizinkan untuk diisi
    protected $fillable = ['UserID', 'BukuID', 'Ulasan', 'Rating'];

    // AKTIFKAN INI (Ubah false jadi true atau hapus barisnya)
    public $timestamps = true; 

    public function user() {
        return $this->belongsTo(User::class, 'UserID', 'UserID');
    }

    public function buku() {
        return $this->belongsTo(Buku::class, 'BukuID', 'BukuID');
    }
}