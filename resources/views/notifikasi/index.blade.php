<!-- resources/views/notifikasi/index.blade.php -->
@extends('layouts.app')

@section('title', 'Notifikasi')

@push('styles')
<style>
    .notif-page-item {
        background: white;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 12px;
        display: flex;
        gap: 16px;
        align-items: flex-start;
        box-shadow: 0 2px 4px rgba(0,0,0,0.04);
        transition: all 0.2s;
    }
    .notif-page-item:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    .notif-page-item.unread {
        border-left: 4px solid #22c55e;
        background: #f0fdf4;
    }
    .notif-page-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .notif-page-icon.reminder { background: #d1fae5; color: #065f46; }
    .notif-page-icon.warning { background: #fef3c7; color: #92400e; }
    .notif-page-content { flex: 1; }
    .notif-page-title { font-weight: 600; color: #1f2937; margin-bottom: 4px; }
    .notif-page-message { color: #6b7280; font-size: 0.9rem; line-height: 1.5; margin-bottom: 6px; }
    .notif-page-meta { display: flex; gap: 15px; font-size: 0.8rem; color: #9ca3af; }
    .notif-page-meta a { color: #16a34a; text-decoration: none; }
    .notif-page-meta a:hover { text-decoration: underline; }
</style>
@endpush

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h1 style="font-size: 1.5rem; color: #1f2937;">
            <i class="fas fa-bell" style="color: #fbbf24; margin-right: 10px;"></i>
            Semua Notifikasi
        </h1>
        <form action="{{ route('notifikasi.read-all') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-secondary" style="font-size: 0.9rem;">
                <i class="fas fa-check-double"></i> Tandai Semua Dibaca
            </button>
        </form>
    </div>

    @forelse($notifikasis as $notif)
        <div class="notif-page-item {{ $notif->dibaca ? '' : 'unread' }}">
            <div class="notif-page-icon {{ $notif->tipe }}">
                <i class="fas {{ $notif->tipe === 'warning' ? 'fa-exclamation-triangle' : 'fa-bell' }}"></i>
            </div>
            <div class="notif-page-content">
                <div class="notif-page-title">{{ $notif->judul }}</div>
                <div class="notif-page-message">{{ $notif->pesan }}</div>
                <div class="notif-page-meta">
                    <span><i class="far fa-clock"></i> {{ $notif->created_at->diffForHumans() }}</span>
                    @if($notif->penyewaan)
                        <span>
                            <i class="fas fa-link"></i>
                            <a href="{{ route('penyewaan.show', $notif->penyewaan->id) }}">
                                Lihat Penyewaan {{ $notif->penyewaan->kode_penyewaan }}
                            </a>
                        </span>
                    @endif
                    @if(!$notif->dibaca)
                        <span style="color: #22c55e; font-weight: 500;">● Belum dibaca</span>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="card" style="text-align: center; padding: 60px 20px;">
            <i class="fas fa-bell-slash" style="font-size: 3rem; color: #d1d5db; margin-bottom: 15px;"></i>
            <h3 style="color: #6b7280; font-weight: 500; margin-bottom: 8px;">Belum ada notifikasi</h3>
            <p style="color: #9ca3af;">Notifikasi reminder pengembalian akan muncul di sini</p>
        </div>
    @endforelse

    <div style="margin-top: 20px;">
        {{ $notifikasis->links() }}
    </div>
@endsection