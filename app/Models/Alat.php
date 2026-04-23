<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Alat extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'alats';

    protected $fillable = [
        'kode_alat',
        'nama_alat',
        'merk',
        'kategori',
        'spesifikasi',
        'foto',
        'status',
        'harga_sewa_per_hari'
    ];

    protected $dates = ['deleted_at'];
}