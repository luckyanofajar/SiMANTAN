<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Penyewaan extends Model
{
    protected $fillable = [
        'kode_penyewaan',
        'user_id',
        'alat_id',
        'tanggal_sewa',
        'tanggal_kembali_rencana',
        'durasi_hari',
        'total_biaya',
        'status',
        'keterangan',
        'payment_method',
        'payment_status',
        'payment_proof',
        'paid_at',
    ];

    protected $casts = [
        'tanggal_sewa' => 'date',
        'tanggal_kembali_rencana' => 'date',
        'paid_at' => 'datetime',
    ];

    // 🔥 SISA HARI (positif = masih ada waktu, 0 = hari ini, negatif = terlambat)
    public function getSisaHariAttribute(): int
    {
        if (!$this->tanggal_kembali_rencana) {
            return 0;
        }
        return now()->startOfDay()->diffInDays($this->tanggal_kembali_rencana->startOfDay(), false);
    }

    // 🔥 PERLU REMINDER? (H-2 sampai H-0, status aktif)
    public function getButuhReminderAttribute(): bool
    {
        $statusAktif = ['disetujui', 'berlangsung'];
        if (!in_array($this->status, $statusAktif)) {
            return false;
        }
        return $this->sisa_hari <= 2 && $this->sisa_hari >= 0;
    }

    // 🔥 SUDAH OVERDUE?
    public function getSudahOverdueAttribute(): bool
    {
        $statusAktif = ['disetujui', 'berlangsung'];
        return $this->sisa_hari < 0 && in_array($this->status, $statusAktif);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function alat()
    {
        return $this->belongsTo(Alat::class);
    }

    public function notifikasis(): HasMany
    {
        return $this->hasMany(Notifikasi::class);
    }
}