@extends('layouts.app')

@section('title', 'Bukti Modal ' . $modal->kode_modal)
@section('page_title', 'Rincian Pemberian Modal')
@section('page_subtitle', 'Bukti pencatatan modal budidaya ' . $modal->kode_modal)

@section('content')
@php
    // Kembali ke halaman sebelumnya (daftar modal / detail petani / dashboard, dst).
    // Kalau tidak ada halaman sebelumnya yang aman (misal dibuka langsung,
    // atau habis dari form create), jatuh ke daftar modal.
    $previousUrl = url()->previous();
    $backUrl = route('pengepul.modal.index');
    if ($previousUrl && $previousUrl !== url()->current() && str_starts_with($previousUrl, url('/')) && !str_contains($previousUrl, '/create') && !str_contains($previousUrl, '/edit')) {
        $backUrl = $previousUrl;
    }
@endphp
<div class="max-w-xl mx-auto">
    <div class="mb-4">
        <a href="{{ $backUrl }}" aria-label="Kembali" title="Kembali" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white hover:bg-slate-50 text-slate-800 border border-slate-200 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
    </div>
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8 space-y-6">

        <div class="flex items-center justify-between border-b-2 border-[#eab308] pb-4">
            <div>
                <span class="text-xs text-slate-400 font-mono font-medium block">NO. BUKTI MODAL</span>
                <h3 class="text-xl font-black text-slate-900">{{ $modal->kode_modal }}</h3>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $modal->jenis_modal === 'barang' ? 'bg-[#14532d]/10 text-[#14532d]' : 'bg-[#eab308]/15 text-[#92400e]' }}">
                {{ $modal->jenis_modal === 'barang' ? 'Bahan / Barang' : 'Uang Tunai' }}
            </span>
        </div>

        <div class="space-y-3 text-sm">
            <div class="flex justify-between py-1 border-b border-slate-50">
                <span class="text-slate-500 text-xs">Petani Penerima</span>
                <span class="font-bold text-slate-900">{{ $modal->petani->nama_petani }}</span>
            </div>

            <div class="flex justify-between py-1 border-b border-slate-50">
                <span class="text-slate-500 text-xs">Tanggal Pemberian</span>
                <span class="font-semibold text-slate-800">{{ \Carbon\Carbon::parse($modal->tanggal_pemberian)->translatedFormat('d F Y') }}</span>
            </div>

            <div class="flex justify-between py-1 border-b border-slate-50">
                <span class="text-slate-500 text-xs">Waktu Dicatat</span>
                <span class="font-semibold text-slate-800">{{ $modal->created_at->translatedFormat('d F Y, H:i') }} WITA</span>
            </div>

            <div class="flex justify-between py-1 border-b border-slate-50">
                <span class="text-slate-500 text-xs">Kategori Kebutuhan</span>
                <span class="font-semibold text-slate-800">{{ $modal->kategori_kebutuhan }}</span>
            </div>

            <div class="flex justify-between py-1 border-b border-slate-50">
                <span class="text-slate-500 text-xs">Rincian Barang / Keperluan</span>
                <span class="font-medium text-slate-700 text-right">{{ $modal->rincian_barang ?? '-' }}</span>
            </div>

            <div class="flex justify-between py-1 border-b border-slate-50">
                <span class="text-slate-500 text-xs">Dicatat Oleh</span>
                <span class="font-medium text-slate-700">{{ $modal->user->name ?? 'Pengepul' }}</span>
            </div>

            <div class="flex justify-between items-center py-2.5 px-3 rounded-xl bg-[#14532d] border-b-2 border-[#eab308] text-base font-black">
                <span class="text-white text-sm">Total Nominal Modal:</span>
                <span class="text-[#eab308] font-black text-lg whitespace-nowrap">Rp {{ number_format($modal->nominal, 0, ',', '.') }}</span>
            </div>

            @if($modal->catatan)
                <div class="p-3 bg-slate-50 rounded-xl text-xs text-slate-600">
                    <strong class="block text-slate-800 mb-0.5">Catatan:</strong>
                    {{ $modal->catatan }}
                </div>
            @endif
        </div>

        <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center sm:justify-between gap-3 pt-4 border-t border-slate-100">
            <form action="{{ route('pengepul.modal.destroy', $modal) }}" method="POST" class="w-full sm:w-auto" onsubmit="return confirm('Hapus catatan modal ini? Kewajiban petani akan otomatis dihitung ulang.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full sm:w-auto px-3.5 py-2.5 sm:py-2 rounded-xl text-rose-600 hover:bg-rose-50 text-xs font-bold transition text-left">
                    Hapus Bukti
                </button>
            </form>

            <a href="{{ $backUrl }}" class="w-full sm:w-auto px-4 py-2.5 sm:py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-800 border border-slate-200 text-xs font-bold transition flex items-center justify-center">
                &larr; Kembali
            </a>
        </div>
    </div>
</div>
@endsection
