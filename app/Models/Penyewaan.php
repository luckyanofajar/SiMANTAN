<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
    
        //pembayaran
        'payment_method',
        'payment_status',
        'payment_proof',
        'paid_at',
];

    protected $casts = [
        'tanggal_sewa' => 'date',
        'tanggal_kembali_rencana' => 'date',
    ];

    // Relasi ke user (petani)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke alat
    public function alat()
    {
        return $this->belongsTo(Alat::class);
    }
}