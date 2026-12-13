<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Barang extends Model
{
    protected $fillable = [
        'kode_barang',
        'nama',
        'kategori_id',
        'supplier_id',
        'stok',
        'satuan',
        'foto',
        'deskripsi',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function permintaans(): BelongsToMany
    {
        return $this->belongsToMany(Permintaan::class, 'detail_permintaans')
            ->withPivot('jumlah')
            ->withTimestamps();
    }
}
