<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlatOlahraga extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_barang',
        'status_barang',
        'gambar_barang',
        'jumlah_barang',
    ];
    
    /**
     * Normalize status values to ensure consistency
     */
    public function normalizeStatus()
    {
        $statusMap = [
            'tersedia' => 'Tersedia',
            'dipinjam' => 'Dipinjam',
            'ditolak' => 'Ditolak',
        ];
        
        if (array_key_exists($this->status_barang, $statusMap)) {
            $this->update(['status_barang' => $statusMap[$this->status_barang]]);
        }
    }
}
