@extends('layouts.app')

@section('title', 'Pengaturan Template WhatsApp')
@section('page_title', 'Pengaturan Template WhatsApp')
@section('page_subtitle', 'Pilih template yang mau diubah')

@section('back_button')
    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('pengepul.wa_log.index') }}" aria-label="Kembali" title="Kembali" class="shrink-0 -ml-2 w-11 h-11 inline-flex items-center justify-center rounded-xl text-slate-800 hover:bg-slate-50 transition">
        <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
@endsection

@section('content')
<div class="space-y-4 sm:space-y-6 pb-6">

    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
        Pilih satu template untuk diubah. Penanda dalam kurung kurawal, misalnya
        <span class="font-bold text-[#14532d]">{nama_petani}</span>, akan diganti data asli saat pesan dikirim.
    </p>

    <div class="space-y-3">
        @foreach($templates as $kunci => $template)
            <a href="{{ route('template_wa.edit', $kunci) }}"
                class="flex items-center gap-3 min-h-11 bg-white p-4 sm:p-5 rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-xs hover:border-[#15803d] hover:bg-[#f7faf7] transition">
                <span class="min-w-0 flex-1">
                    <span class="flex flex-wrap items-center gap-2">
                        <span class="font-bold text-sm sm:text-base text-slate-900">{{ $template['judul'] }}</span>
                        @if($template['diubah'])
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full border border-[#eab308] bg-white text-[#92400e]">Sudah diubah</span>
                        @else
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full border border-slate-300 bg-white text-slate-600">Bawaan</span>
                        @endif
                    </span>
                    <span class="block text-xs text-slate-600 mt-0.5">{{ $template['keterangan'] }}</span>
                </span>
                <svg aria-hidden="true" class="w-5 h-5 shrink-0 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        @endforeach
    </div>
</div>
@endsection
