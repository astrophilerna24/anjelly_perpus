<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KoleksiPribadi extends Model
{
    // Sesuaikan dengan nama tabel yang barusan dibuat
    protected $table = 'koleksi_pribadi'; 
    protected $primaryKey = 'KoleksiID';
    protected $fillable = ['UserID', 'BukuID'];
    
    // Aktifkan ini kalau tadi di SQL kamu pakai created_at/updated_at
    public $timestamps = true; 

    public function buku() {
        return $this->belongsTo(Buku::class, 'BukuID', 'BukuID');
    }
}