<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Penyewaan;
use App\Models\Alat;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // =======================
        // DASHBOARD ADMIN
        // =======================
        if ($user->role === 'admin') {

            // Statistik utama
            $stats = [
                'total_penyewaan' => Penyewaan::count(),
                'penyewaan_pending' => Penyewaan::where('status','pending')->count(),
                'penyewaan_berlangsung' => Penyewaan::where('status','berlangsung')->count(),
                'penyewaan_selesai' => Penyewaan::where('status','selesai')->count(),
                'total_alat' => Alat::count(),
                'alat_tersedia' => Alat::where('status','tersedia')->count(),
                'alat_disewa' => Alat::where('status','disewa')->count(),
                'total_petani' => User::where('role','petani')->count(),
            ];

            // 🔥 FINANSIAL BARU
            $finansial = [
                'pendapatan_bulan_ini' => Penyewaan::where('status','selesai')
                    ->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->sum('total_biaya'),
                'pendapatan_tahun_ini' => Penyewaan::where('status','selesai')
                    ->whereYear('created_at', now()->year)
                    ->sum('total_biaya'),
                'pendapatan_bulan_lalu' => Penyewaan::where('status','selesai')
                    ->whereMonth('created_at', now()->subMonth()->month)
                    ->whereYear('created_at', now()->subMonth()->year)
                    ->sum('total_biaya'),
            ];

            // Hitung persentase growth
            $growth = $finansial['pendapatan_bulan_lalu'] > 0 
                ? round((($finansial['pendapatan_bulan_ini'] - $finansial['pendapatan_bulan_lalu']) / $finansial['pendapatan_bulan_lalu']) * 100, 1)
                : 0;

            // Penyewaan pending
            $pending_list = Penyewaan::with(['user','alat'])
                ->where('status','pending')
                ->latest()
                ->take(5)
                ->get();

            // Alat sedang dipakai
            $alat_dipakai = Alat::where('status','disewa')
                ->latest()
                ->take(5)
                ->get();

            // Penyewaan terbaru
            $penyewaan_terbaru = Penyewaan::with(['alat','user'])
                ->latest()
                ->take(5)
                ->get();

            // Grafik per bulan
            $grafik_bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
            $grafik_data = [];
            for ($i = 1; $i <= 12; $i++) {
                $grafik_data[] = Penyewaan::whereMonth('created_at',$i)
                    ->whereYear('created_at',date('Y'))
                    ->count();
            }

            // 🔥 DATA NOTIFIKASI
            $notif_count = Penyewaan::where('status','pending')->count();

            return view('dashboard.admin', compact(
                'stats',
                'finansial',
                'growth',
                'pending_list',
                'alat_dipakai',
                'penyewaan_terbaru',
                'grafik_bulan',
                'grafik_data',
                'notif_count'
            ));
        }

        // =======================
        // DASHBOARD PETANI
        // =======================
        $penyewaan_saya = Penyewaan::with('alat')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('dashboard.petani', [
            'total_penyewaan' => $penyewaan_saya->count(),
            'selesai' => $penyewaan_saya->where('status','selesai')->count(),
            'berlangsung' => $penyewaan_saya->where('status','berlangsung')->count(),
            'pending' => $penyewaan_saya->where('status','pending')->count(),
            'penyewaan_saya' => $penyewaan_saya
        ]);
    }

    // 🔥 API UNTUK NOTIFIKASI REAL-TIME
    public function getNotifikasi()
    {
        $pending = Penyewaan::where('status','pending')->count();
        $latest = Penyewaan::with(['user','alat'])
            ->where('status','pending')
            ->latest()
            ->take(3)
            ->get()
            ->map(function($p) {
                return [
                    'id' => $p->id,
                    'kode' => $p->kode_penyewaan,
                    'petani' => $p->user->name,
                    'alat' => $p->alat->nama_alat,
                    'waktu' => $p->created_at->diffForHumans()
                ];
            });

        return response()->json([
            'count' => $pending,
            'data' => $latest
        ]);
    }
}