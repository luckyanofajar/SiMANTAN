<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;    // Kebal error reset password
use Illuminate\Support\Facades\Storage; // Kebal error hapus file avatar foto
use App\Models\Penyewaan;
use App\Models\Alat;
use App\Models\User;
use App\Models\Notifikasi;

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

            // FINANSIAL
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

            $growth = $finansial['pendapatan_bulan_lalu'] > 0 
                ? round((($finansial['pendapatan_bulan_ini'] - $finansial['pendapatan_bulan_lalu']) / $finansial['pendapatan_bulan_lalu']) * 100, 1)
                : 0;

            $pending_list = Penyewaan::with(['user','alat'])
                ->where('status','pending')
                ->latest()
                ->take(5)
                ->get();

            $alat_dipakai = Alat::where('status','disewa')
                ->latest()
                ->take(5)
                ->get();

            $penyewaan_terbaru = Penyewaan::with(['alat','user'])
                ->latest()
                ->take(5)
                ->get();

            $grafik_bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
            $grafik_data = [];
            for ($i = 1; $i <= 12; $i++) {
                $grafik_data[] = Penyewaan::whereMonth('created_at',$i)
                    ->whereYear('created_at',date('Y'))
                    ->count();
            }

            // Notifikasi admin = pending penyewaan
            $notif_count = Penyewaan::where('status','pending')->count();

            $users = User::latest()->get();

            return view('dashboard.admin', compact(
                'stats',
                'finansial',
                'growth',
                'pending_list',
                'alat_dipakai',
                'penyewaan_terbaru',
                'grafik_bulan',
                'grafik_data',
                'notif_count',
                'users'
            ));
        }

        // =======================
        // DASHBOARD PETANI
        // =======================
        $penyewaan_saya = Penyewaan::with('alat')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        // NOTIFIKASI REMINDER UNTUK PETANI
        $notifikasi_terbaru = Notifikasi::where('user_id', $user->id)
            ->with('penyewaan.alat')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $notifikasi_belum_dibaca = Notifikasi::where('user_id', $user->id)
            ->belumDibaca()
            ->count();

        // PENGINGAT PENGEMBALIAN
        $pengingat_pengembalian = $penyewaan_saya
            ->filter(function($p) {
                return $p->butuh_reminder || $p->sudah_overdue;
            })
            ->sortBy('tanggal_kembali_rencana')
            ->take(3);

        return view('dashboard.petani', [
            'total_penyewaan' => $penyewaan_saya->count(),
            'selesai' => $penyewaan_saya->where('status','selesai')->count(),
            'berlangsung' => $penyewaan_saya->where('status','berlangsung')->count(),
            'pending' => $penyewaan_saya->where('status','pending')->count(),
            'penyewaan_saya' => $penyewaan_saya,
            'notifikasi_terbaru' => $notifikasi_terbaru,
            'notifikasi_belum_dibaca' => $notifikasi_belum_dibaca,
            'pengingat_pengembalian' => $pengingat_pengembalian,
        ]);
    }

    // API untuk notifikasi real-time (admin)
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

    // Menampilkan daftar user ke admin
    public function users()
    {
        $users = User::latest()->get();
        return view('dashboard.users', compact('users'));
    }

    // Menghapus user secara aman (Anti Crash Foreign Key)
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        // Validasi Relasi: Cek data transaksi di database
        $punyaTransaksi = Penyewaan::where('user_id', $user->id)->exists();
        if ($punyaTransaksi) {
            return redirect()->back()->with('error', 'Gagal dihapus! User ini memiliki riwayat data penyewaan di sistem.');
        }

        // Hapus file foto dari local disk storage jika ada
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->delete();
        return redirect()->back()->with('success', 'Data user dan fotonya berhasil dihapus bersih, bro!');
    }

    // Proses Force Instant Reset Password
    public function resetPassword($id)
    {
        $user = User::findOrFail($id);
        
        // Simpan enkripsi password default baru
        $user->password = Hash::make('password123');
        $user->save();

        return redirect()->back()->with('success', 'Password berhasil direset menjadi: password123');
    }
}