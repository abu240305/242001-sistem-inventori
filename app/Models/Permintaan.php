<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Permintaan extends Model
{
    use SoftDeletes;

    public const STATUS_DIAJUKAN = 'diajukan';

    public const STATUS_DIVERIFIKASI = 'diverifikasi';

    public const STATUS_DISETUJUI = 'disetujui';

    public const STATUS_DITOLAK = 'ditolak';

    public const STATUS_SELESAI = 'selesai';

    public const STATUSES = [
        self::STATUS_DIAJUKAN,
        self::STATUS_DIVERIFIKASI,
        self::STATUS_DISETUJUI,
        self::STATUS_DITOLAK,
        self::STATUS_SELESAI,
    ];

    protected $fillable = [
        'kode_permintaan',
        'user_id',
        'tanggal_permintaan',
        'keperluan',
        'berkas_pendukung',
        'status',
        'catatan_verifikasi',
        'verified_by',
        'verified_at',
        'approved_by',
        'approved_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_permintaan' => 'date',
            'verified_at' => 'datetime',
            'approved_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function barangs(): BelongsToMany
    {
        return $this->belongsToMany(Barang::class, 'detail_permintaans')
            ->withPivot('jumlah')
            ->withTimestamps();
    }

    public function detailPermintaans(): HasMany
    {
        return $this->hasMany(DetailPermintaan::class);
    }
}
