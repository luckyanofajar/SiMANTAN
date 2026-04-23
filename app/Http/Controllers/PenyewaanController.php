<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Penyewaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PenyewaanController extends Controller
{
    // =====================
    // LIST PENYEWAAN
    // =====================
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            $penyewaans = Penyewaan::with(['user', 'alat'])
                ->latest()
                ->get();
        } else {
            $penyewaans = Penyewaan::with('alat')
                ->where('user_id', Auth::id())
                ->latest()
                ->get();
        }

        return view('penyewaan.index', compact('penyewaans'));
    }

    // =====================
    // FORM BOOKING
    // =====================
    public function create()
    {
        $alats = Alat::where('status', 'tersedia')->get();
        return view('penyewaan.create', compact('alats'));
    }

    // =====================
    // SIMPAN BOOKING (PENDING)
    // =====================
    public function store(Request $request)
{
    $request->validate([
        'alat_id' => 'required|exists:alats,id',
        'tanggal_sewa' => 'required|date|after_or_equal:today',
        'tanggal_kembali_rencana' => 'required|date|after:tanggal_sewa',
        'payment_method' => 'required',
    ]);

    $alat = Alat::findOrFail($request->alat_id);

    $tgl_sewa = Carbon::parse($request->tanggal_sewa);
    $tgl_kembali = Carbon::parse($request->tanggal_kembali_rencana);
    $durasi = $tgl_sewa->diffInDays($tgl_kembali);
    $total = $durasi * $alat->harga_sewa_per_hari;

    // 🔥 Upload bukti bayar
    $bukti = null;

    if ($request->hasFile('payment_proof')) {
        $bukti = $request->file('payment_proof')
            ->store('payment_proofs', 'public');
    }

    Penyewaan::create([
        'kode_penyewaan' => 'SEWA-' . strtoupper(Str::random(6)),
        'user_id' => Auth::id(),
        'alat_id' => $request->alat_id,
        'tanggal_sewa' => $request->tanggal_sewa,
        'tanggal_kembali_rencana' => $request->tanggal_kembali_rencana,
        'durasi_hari' => $durasi,
        'total_biaya' => $total,

        // status awal
        'status' => 'pending',

        // 🔥 PAYMENT
        'payment_method' => $request->payment_method,
        'payment_status' => 'belum_bayar',
        'payment_proof' => $bukti,
        'paid_at' => $bukti ? now() : null,

        'keterangan' => $request->keterangan,
    ]);

    return redirect()->route('penyewaan.index')
        ->with('success', 'Pengajuan berhasil! Menunggu verifikasi pembayaran.');
}
    // =====================
    // DETAIL PENYEWAAN
    // =====================
    public function show($id)
    {
        $penyewaan = Penyewaan::with(['alat', 'user'])
            ->findOrFail($id);

        if (Auth::user()->role !== 'admin' &&
            $penyewaan->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak!');
        }

        return view('penyewaan.show', compact('penyewaan'));
    }

    // =====================
    // APPROVE ADMIN
    // =====================
    public function approve($id)
{
    $penyewaan = Penyewaan::findOrFail($id);

    // ubah status penyewaan
    $penyewaan->update([
        'status' => 'berlangsung'
    ]);

    // ubah status alat
    $penyewaan->alat->update([
        'status' => 'disewa'
    ]);

    return back()->with('success','Penyewaan disetujui');
}
    

    // =====================
    // SELESAI (PENGEMBALIAN)
    // =====================
    public function selesai($id)
{
    $p = Penyewaan::findOrFail($id);

    $today = Carbon::today();
    $rencana = Carbon::parse($p->tanggal_kembali_rencana);

    $terlambat = 0;

    if ($today->gt($rencana)) {
        $terlambat = $today->diffInDays($rencana);
    }

    $dendaPerHari = 20000; // bebas atur
    $denda = $terlambat * $dendaPerHari;

    $p->update([
        'status' => 'selesai',
        'tanggal_kembali_real' => $today,
        'denda' => $denda
    ]);

    $p->alat->update([
        'status' => 'tersedia'
    ]);

    return back()->with('success','Penyewaan selesai + denda dihitung');
}
    //verifikasi
    public function verifikasi($id)
{
    $p = Penyewaan::findOrFail($id);

    $p->update([
        'payment_status' => 'lunas',
        'paid_at' => now()
    ]);

    return back()->with('success','Pembayaran diverifikasi');
}

public function transfer($id)
{
    $p = Penyewaan::with('alat','user')->findOrFail($id);

    $rekening = [
        'bank' => 'BCA',
        'no_rek' => '1234567890',
        'nama' => 'Gapoktan SIMANTAN'
    ];

    return view('penyewaan.transfer',
        compact('p','rekening'));
}

}

