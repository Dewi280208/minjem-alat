<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'laporans';

    // Kolom yang boleh diisi manual
    protected $fillable = [
        'nama_produk',
        'kategori',
        'jumlah',
        'harga',
        'tanggal'
    ];
}