<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriBuku extends Model
{
    use HasFactory;

    // KASIH TAU LARAVEL NAMA TABELNYA INI, BUKAN kategori_bukus
    protected $table = 'kategoribuku'; 

    protected $primaryKey = 'KategoriID';
    protected $fillable = ['NamaKategori'];

    public function buku()
    {
        return $this->hasMany(Buku::class, 'KategoriID', 'KategoriID');
    }
}