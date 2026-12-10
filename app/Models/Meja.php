<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meja extends Model
{
    use HasFactory;

    protected $table = 'meja';

    protected $fillable = [
        'area_id',
        'nama_meja',
        'kapasitas',
        'harga_booking',
        'minimal_order',
        'stok',
        'foto',
    ];

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    // Jalan pintas foto: nanti dipanggil sebagai $item->foto_url
    public function getFotoUrlAttribute(): string
    {
        // 1. Jika admin sudah upload foto, tampilkan foto dari folder storage
        if ($this->foto) {
            return asset('storage/' . $this->foto);
        }

        // 2. Jika foto masih kosong, tampilkan gambar cadangan bertuliskan nama kafe
        $gambarDefault = '<svg xmlns="http://www.w3.org/2000/svg" width="600" height="360"><rect width="100%" height="100%" fill="#212529"/><text x="50%" y="50%" dominant-baseline="middle" text-anchor="middle" fill="#ffc107" font-family="sans-serif" font-size="22" font-weight="bold">Oh Sure! Coffee &amp; Eatery</text></svg>';

        return 'data:image/svg+xml;utf8,' . rawurlencode($gambarDefault);
    }
}