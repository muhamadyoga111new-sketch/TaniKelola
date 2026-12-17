@extends('layouts.app')

@section('title', 'Kwitansi Bayar Tunai ' . $pembayaran->kode_pembayaran)
@section('page_title', 'Bukti Kwitansi Pembayaran Tunai')
@section('page_subtitle', 'Pelunasan / cicilan utang kewajiban ' . $pembayaran->kode_pembayaran)

@php
    // Kembali ke halaman sebelumnya (daftar modal / detail petani / dashboard, dst).
    // Kalau tidak ada halaman sebelumnya yang aman (misal dibuka langsung,
    // atau habis dari form create), jatuh ke daftar pembayaran.
    $previousUrl = url()->previous();
    $backUrl = route('pengepul.pembayaran.index');
    if ($previousUrl && $previousUrl !== url()->current() && str_starts_with($previousUrl, url('/')) && !str_contains($previousUrl, '/create') && !str_contains($previousUrl, '/edit')) {
        $backUrl = $previousUrl;
    }
@endphp

@section('back_button')
    <a href="{{ $backUrl }}" aria-label="Kembali" title="Kembali" class="shrink-0 -ml-2 w-11 h-11 inline-flex items-center justify-center rounded-xl text-slate-800 hover:bg-slate-50 transition">
        <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
@endsection

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8 space-y-6">

        <div class="flex items-center justify-between border-b-2 border-[#eab308] pb-4">
            <div>
                <span class="text-xs text-slate-500 font-mono font-medium block">NO. KWITANSI TUNAI</span>
                <h3 class="text-xl font-black text-slate-900">{{ $pembayaran->kode_pembayaran }}</h3>
            </div>
            @if($pembayaran->sisa_kewajiban_sesudah <= 0)
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#14532d] text-white">
                    Lunas
                </span>
            @else
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#eab308]/15 text-[#92400e]">
                    Cicilan Tunai
                </span>
            @endif
        </div>

        <div class="space-y-3 text-sm">
            <div class="flex justify-between py-1 border-b border-slate-50">
                <span class="text-slate-500 text-xs">Petani Pembayar</span>
                <span class="font-bold text-slate-900">{{ $pembayaran->petani->nama_petani }}</span>
            </div>

            <div class="flex justify-between py-1 border-b border-slate-50">
                <span class="text-slate-500 text-xs">Tanggal Pembayaran</span>
                <span class="font-semibold text-slate-800">{{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->translatedFormat('d F Y') }}</span>
            </div>

            <div class="flex justify-between py-1 border-b border-slate-50">
                <span class="text-slate-500 text-xs">Waktu Dicatat</span>
                <span class="font-semibold text-slate-800">{{ $pembayaran->created_at->translatedFormat('d F Y, H:i') }} WITA</span>
            </div>

            <div class="flex justify-between py-1 border-b border-slate-50">
                <span class="text-slate-500 text-xs">Metode Pembayaran</span>
                <span class="font-semibold text-slate-800">{{ $pembayaran->metode_bayar }}</span>
            </div>
            <div class="flex justify-between py-1 border-b border-slate-50">
                <span class="text-slate-500 text-xs">Status WhatsApp</span>
                @if($pembayaran->status_wa === 'terkirim')
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#14532d]/10 text-[#14532d]">Terkirim</span>
                @elseif($pembayaran->status_wa === 'simulasi')
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#eab308]/15 text-[#92400e]">Simulasi</span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">Menunggu</span>
                @endif
            </div>

            <div class="flex justify-between py-1 border-b border-slate-50">
                <span class="text-slate-500 text-xs">Diterima Oleh</span>
                <span class="font-medium text-slate-700">{{ $pembayaran->user->name ?? 'Bapak Mohtar' }}</span>
            </div>

            <div class="flex justify-between items-center py-2.5 px-3 rounded-xl bg-[#14532d] border-b-2 border-[#eab308] text-base font-black">
                <span class="text-white text-sm">Jumlah Pembayaran Tunai:</span>
                <span class="text-[#eab308] font-black text-lg whitespace-nowrap">Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</span>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-2 text-xs">
                <div class="p-3 bg-slate-50 rounded-xl">
                    <span class="text-slate-500 block">Sisa Utang Sebelum:</span>
                    <strong class="text-slate-700 font-bold">Rp {{ number_format($pembayaran->sisa_kewajiban_sebelum, 0, ',', '.') }}</strong>
                </div>
                <div class="p-3 bg-slate-50 rounded-xl">
                    <span class="text-slate-500 block">Sisa Utang Terkini:</span>
                    <strong class="text-rose-600 font-bold">Rp {{ number_format($pembayaran->sisa_kewajiban_sesudah, 0, ',', '.') }}</strong>
                </div>
            </div>

            @if($pembayaran->catatan)
                <div class="p-3 bg-slate-50 rounded-xl text-xs text-slate-600">
                    <strong class="block text-slate-800 mb-0.5">Catatan:</strong>
                    {{ $pembayaran->catatan }}
                </div>
            @endif
        </div>

        <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center sm:justify-between gap-3 pt-4 border-t border-slate-100">
            <form action="{{ route('pengepul.pembayaran.destroy', $pembayaran) }}" method="POST" class="w-full sm:w-auto" data-konfirmasi-judul="Hapus catatan pembayaran?" data-konfirmasi-pesan="Catatan pembayaran {{ $pembayaran->kode_pembayaran }} akan dihapus. Kewajiban petani akan disesuaikan kembali.">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full sm:w-auto px-3.5 py-2.5 sm:py-2 rounded-xl text-rose-600 hover:bg-rose-50 text-xs font-bold transition text-left min-h-11 inline-flex items-center justify-center">
                    Hapus Kwitansi
                </button>
            </form>

        </div>
    </div>
</div>
@endsection
