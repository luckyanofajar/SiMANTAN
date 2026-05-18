<?php
// app/Http/Controllers/NotifikasiController.php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    /**
     * API: Ambil notifikasi user yang login
     */
    public function index(): JsonResponse
    {
        $notifikasis = Notifikasi::where('user_id', auth()->id())
            ->with('penyewaan.alat')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $belumDibaca = Notifikasi::where('user_id', auth()->id())
            ->belumDibaca()
            ->count();

        return response()->json([
            'notifikasis' => $notifikasis,
            'belum_dibaca' => $belumDibaca
        ]);
    }

    /**
     * Tandai satu notifikasi sebagai dibaca
     */
    public function markAsRead(Notifikasi $notifikasi): JsonResponse
    {
        if ($notifikasi->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $notifikasi->update([
            'dibaca' => true,
            'dibaca_at' => now()
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * Tandai semua notifikasi sebagai dibaca
     */
    public function markAllAsRead(): JsonResponse
    {
        Notifikasi::where('user_id', auth()->id())
            ->where('dibaca', false)
            ->update([
                'dibaca' => true,
                'dibaca_at' => now()
            ]);

        return response()->json(['success' => true]);
    }

    /**
     * Halaman daftar notifikasi lengkap
     */
    public function showAll()
    {
        $notifikasis = Notifikasi::where('user_id', auth()->id())
            ->with('penyewaan.alat')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('notifikasi.index', compact('notifikasis'));
    }
}