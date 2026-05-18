<?php
// app/Services/NotifikasiService.php

namespace App\Services;

use App\Models\Penyewaan;
use App\Models\Notifikasi;

class NotifikasiService
{
    /**
     * Generate notifikasi reminder untuk semua penyewaan aktif
     */
    public function generateReminder(): void
    {
        $penyewaanAktif = Penyewaan::whereIn('status', ['disetujui', 'berlangsung', 'pending'])
            ->whereNotNull('tanggal_kembali_rencana')
            ->with(['user', 'alat'])
            ->get();

        foreach ($penyewaanAktif as $sewa) {
            // Skip kalo belum waktunya reminder
            if (!$sewa->butuh_reminder && !$sewa->sudah_overdue) {
                continue;
            }

            // Cek apakah notifikasi untuk penyewaan ini sudah ada hari ini
            $sudahAda = Notifikasi::where('penyewaan_id', $sewa->id)
                ->whereDate('created_at', today())
                ->exists();

            if ($sudahAda) {
                continue;
            }

            // Generate notifikasi sesuai kondisi
            if ($sewa->sudah_overdue) {
                $this->createOverdueNotif($sewa);
            } elseif ($sewa->butuh_reminder) {
                $this->createReminderNotif($sewa);
            }
        }
    }

    private function createReminderNotif(Penyewaan $sewa): void
    {
        $sisa = $sewa->sisa_hari;
        $tglKembali = $sewa->tanggal_kembali_rencana->format('d M Y');
        $namaUser = $sewa->user->name ?? 'Petani';
        $namaAlat = $sewa->alat->nama_alat ?? 'Alat';

        if ($sisa === 0) {
            $judul = '⏰ Pengembalian Hari Ini!';
            $pesan = "Halo {$namaUser}, hari ini ({$tglKembali}) adalah batas pengembalian alat **{$namaAlat}** (Kode: {$sewa->kode_penyewaan}). Jangan lupa kembalikan tepat waktu ya!";
        } elseif ($sisa === 1) {
            $judul = '⏰ Pengembalian Besok!';
            $pesan = "Halo {$namaUser}, alat **{$namaAlat}** (Kode: {$sewa->kode_penyewaan}) harus dikembalikan besok ({$tglKembali}). Siap-siap ya!";
        } else {
            $judul = "⏰ Pengembalian dalam {$sisa} hari";
            $pesan = "Halo {$namaUser}, alat **{$namaAlat}** (Kode: {$sewa->kode_penyewaan}) harus dikembalikan pada {$tglKembali}. Sisa waktu: **{$sisa} hari**.";
        }

        Notifikasi::create([
            'user_id' => $sewa->user_id,
            'penyewaan_id' => $sewa->id,
            'judul' => $judul,
            'pesan' => $pesan,
            'tipe' => 'reminder',
        ]);
    }

    private function createOverdueNotif(Penyewaan $sewa): void
    {
        $hariTerlambat = abs($sewa->sisa_hari);
        $namaUser = $sewa->user->name ?? 'Petani';
        $namaAlat = $sewa->alat->nama_alat ?? 'Alat';

        Notifikasi::create([
            'user_id' => $sewa->user_id,
            'penyewaan_id' => $sewa->id,
            'judul' => '⚠️ Pengembalian Terlambat!',
            'pesan' => "Halo {$namaUser}, alat **{$namaAlat}** (Kode: {$sewa->kode_penyewaan}) sudah terlambat **{$hariTerlambat} hari**. Segera kembalikan alat untuk menghindari denda!",
            'tipe' => 'warning',
        ]);
    }
}