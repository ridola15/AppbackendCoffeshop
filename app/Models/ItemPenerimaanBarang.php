<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemPenerimaanBarang extends Model
{
    protected $guarded = ["id"];

    // Tambahkan relasi ini
    public function produk()
    {
        // Ganti 'id_produk' sesuai dengan nama kolom foreign key di tabel Anda
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}