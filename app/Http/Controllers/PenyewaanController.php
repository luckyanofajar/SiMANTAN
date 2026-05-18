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
        
        // 🔥 DATA REKENING & QRIS LUCYANO
        $paymentInfo = [
            'transfer' => [
                'bank' => 'BCA',
                'no_rek' => '1234567890',
                'nama' => 'Lucyanofajarna',
                'icon' => 'fa-university'
            ],
            'qris' => [
                'nama' => 'Lucyanofajarna',
                'qris_image' => asset('images/qris-lucyano.png'), // 🔥 Nanti ganti sama foto QRIS lo yang beneran
                'icon' => 'fa-qrcode'
            ]
        ];
        
        return view('penyewaan.create', compact('alats', 'paymentInfo'));
    }

    // =====================
    // SIMPAN BOOKING (PENDING)
    // =====================
    public function store(Request $request)
    {
        // 🔥 VALIDASI DINAMIS BERDASARKAN METODE PEMBAYARAN
        $rules = [
            'alat_id' => 'required|exists:alats,id',
            'tanggal_sewa' => 'required|date|after_or_equal:today',
            'tanggal_kembali_rencana' => 'required|date|after:tanggal_sewa',
            'payment_method' => 'required|in:qris,transfer,cash',
            'keterangan' => 'nullable|string|max:500',
        ];

        // Kalau metode QRIS atau Transfer, wajib upload bukti
        if (in_array($request->payment_method, ['qris', 'transfer'])) {
            $rules['payment_proof'] = 'required|image|mimes:jpeg,png,jpg,gif|max:2048';
        } else {
            $rules['payment_proof'] = 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048';
        }

        $validated = $request->validate($rules, [
            'payment_proof.required' => 'Bukti pembayaran wajib diupload untuk metode QRIS/Transfer Bank!',
            'payment_proof.image' => 'File harus berupa gambar!',
            'payment_proof.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif!',
            'payment_proof.max' => 'Ukuran gambar maksimal 2MB!',
        ]);

        $alat = Alat::findOrFail($validated['alat_id']);

        $tgl_sewa = Carbon::parse($validated['tanggal_sewa']);
        $tgl_kembali = Carbon::parse($validated['tanggal_kembali_rencana']);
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
            'alat_id' => $validated['alat_id'],
            'tanggal_sewa' => $validated['tanggal_sewa'],
            'tanggal_kembali_rencana' => $validated['tanggal_kembali_rencana'],
            'durasi_hari' => $durasi,
            'total_biaya' => $total,
            'status' => 'pending',
            'payment_method' => $validated['payment_method'],
            'payment_status' => $bukti ? 'menunggu_verifikasi' : 'belum_bayar',
            'payment_proof' => $bukti,
            'paid_at' => $bukti ? now() : null,
            'keterangan' => $validated['keterangan'],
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
        $penyewaan->update(['status' => 'berlangsung']);
        $penyewaan->alat->update(['status' => 'disewa']);

        return back()->with('success', 'Penyewaan disetujui');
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

        $dendaPerHari = 20000;
        $denda = $terlambat * $dendaPerHari;

        $p->update([
            'status' => 'selesai',
            'tanggal_kembali_real' => $today,
            'denda' => $denda
        ]);

        $p->alat->update(['status' => 'tersedia']);

        return back()->with('success', 'Penyewaan selesai + denda dihitung');
    }

    // =====================
    // VERIFIKASI PEMBAYARAN
    // =====================
    public function verifikasi($id)
    {
        $p = Penyewaan::findOrFail($id);
        $p->update([
            'payment_status' => 'lunas',
            'paid_at' => now()
        ]);

        return back()->with('success', 'Pembayaran diverifikasi');
    }

    // =====================
    // INFO TRANSFER (LEGACY - BISA DIHAPUS KALAU SUDAH PAKAI YANG BARU)
    // =====================
    public function transfer($id)
    {
        $p = Penyewaan::with('alat', 'user')->findOrFail($id);

        $rekening = [
            'bank' => 'BCA',
            'no_rek' => '1234567890',
            'nama' => 'Lucyanofajarna'
        ];

        return view('penyewaan.transfer', compact('p', 'rekening'));
    }
}