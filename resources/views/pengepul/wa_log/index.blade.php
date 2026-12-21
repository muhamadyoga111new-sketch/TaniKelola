@extends('layouts.app')

@section('title', 'Log WhatsApp')
@section('page_title', 'Log WhatsApp')
@section('page_subtitle', 'Catatan notifikasi WhatsApp ke petani')

@section('content')
<div class="space-y-4 sm:space-y-6">

    @php
        $badgeStatus = [
            'sukses' => ['label' => 'Sukses', 'kelas' => 'bg-[#14532d]/10 text-[#14532d]'],
            'simulasi' => ['label' => 'Simulasi', 'kelas' => 'bg-[#eab308]/15 text-[#92400e]'],
            'gagal' => ['label' => 'Gagal', 'kelas' => 'bg-rose-100 text-rose-700'],
        ];
        $garisStatus = [
            'sukses' => 'border-l-[#14532d]',
            'simulasi' => 'border-l-[#eab308]',
            'gagal' => 'border-l-rose-700',
        ];
    @endphp

    <!-- Keadaan gateway -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-xs">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-xl bg-[#14532d]/10 text-[#14532d] flex items-center justify-center shrink-0">
            <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
            </div>
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <h3 class="font-bold text-sm text-slate-900">WhatsApp Gateway Fonnte</h3>
                @if($tokenConfigured)
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#14532d]/10 text-[#14532d]">AKTIF</span>
                @else
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#eab308]/15 text-[#92400e]">SIMULASI</span>
                @endif
            </div>
            <p class="text-xs text-slate-600 mt-1">
                @if($tokenConfigured)
                    Token Fonnte aktif. Notifikasi dikirim ke petani dan hasilnya tercatat di log ini.
                @else
                    Mode simulasi: Fonnte belum live, pesan tidak terkirim sungguhan dan hanya tercatat di log ini.
                @endif
            </p>
            </div>
        </div>
        <a href="{{ route('template_wa.index') }}" class="mt-3 flex w-full sm:w-auto min-h-11 items-center justify-center rounded-xl bg-[#14532d] px-4 text-xs font-bold text-white transition hover:bg-[#166534]">
            Pengaturan Template Chat
        </a>
    </div>

    <!-- Strip ringkasan -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs grid grid-cols-2 lg:grid-cols-4 overflow-hidden">
        <div class="p-4 border-l-4 border-[#14532d]">
            <span class="text-[10px] sm:text-xs text-slate-600 font-bold uppercase tracking-wider">Total Log</span>
            <div class="text-base sm:text-lg font-extrabold text-slate-900 mt-0.5">{{ number_format($totalLogs, 0, ',', '.') }}</div>
        </div>
        <div class="p-4 border-l-4 border-[#eab308]">
            <span class="text-[10px] sm:text-xs text-slate-600 font-bold uppercase tracking-wider">Simulasi</span>
            <div class="text-base sm:text-lg font-extrabold text-[#92400e] mt-0.5">{{ number_format($totalSimulasi, 0, ',', '.') }}</div>
        </div>
        <div class="p-4 border-l-4 border-[#15803d]">
            <span class="text-[10px] sm:text-xs text-slate-600 font-bold uppercase tracking-wider">Sukses</span>
            <div class="text-base sm:text-lg font-extrabold text-[#14532d] mt-0.5">{{ number_format($totalSukses, 0, ',', '.') }}</div>
        </div>
        <div class="p-4 border-l-4 border-rose-700">
            <span class="text-[10px] sm:text-xs text-slate-600 font-bold uppercase tracking-wider">Gagal</span>
            <div class="text-base sm:text-lg font-extrabold text-rose-700 mt-0.5">{{ number_format($totalGagal, 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- Filter status -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-xs">
        <span class="block text-xs font-semibold text-slate-700 mb-2">Filter Status</span>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('pengepul.wa_log.index') }}" @if(!$status) aria-current="page" @endif
                class="flex-1 sm:flex-none px-3 sm:px-4 rounded-xl text-xs font-bold min-h-11 inline-flex items-center justify-center border {{ !$status ? 'bg-[#14532d] text-white border-[#14532d]' : 'bg-white text-slate-700 border-slate-400 hover:bg-slate-50' }}">Semua</a>
            <a href="{{ route('pengepul.wa_log.index', ['status' => 'simulasi']) }}" @if($status === 'simulasi') aria-current="page" @endif
                class="flex-1 sm:flex-none px-3 sm:px-4 rounded-xl text-xs font-bold min-h-11 inline-flex items-center justify-center border {{ $status === 'simulasi' ? 'bg-[#eab308] text-[#1a2e22] border-[#eab308]' : 'bg-white text-slate-700 border-slate-400 hover:bg-slate-50' }}">Simulasi</a>
            <a href="{{ route('pengepul.wa_log.index', ['status' => 'sukses']) }}" @if($status === 'sukses') aria-current="page" @endif
                class="flex-1 sm:flex-none px-3 sm:px-4 rounded-xl text-xs font-bold min-h-11 inline-flex items-center justify-center border {{ $status === 'sukses' ? 'bg-[#14532d] text-white border-[#14532d]' : 'bg-white text-slate-700 border-slate-400 hover:bg-slate-50' }}">Sukses</a>
            <a href="{{ route('pengepul.wa_log.index', ['status' => 'gagal']) }}" @if($status === 'gagal') aria-current="page" @endif
                class="flex-1 sm:flex-none px-3 sm:px-4 rounded-xl text-xs font-bold min-h-11 inline-flex items-center justify-center border {{ $status === 'gagal' ? 'bg-rose-700 text-white border-rose-700' : 'bg-white text-slate-700 border-slate-400 hover:bg-slate-50' }}">Gagal</a>
        </div>
    </div>

    <!-- Tabel laptop -->
    <div class="hidden md:block bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-[#14532d] border-b-2 border-[#eab308] text-[11px] font-bold uppercase tracking-wider text-white">
                    <tr>
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Penerima</th>
                        <th class="py-3 px-4">Tipe Notifikasi</th>
                        <th class="py-3 px-4">Isi Pesan</th>
                        <th class="py-3 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4 text-xs text-slate-600 whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                            <td class="py-3 px-4">
                                <span class="block text-xs font-bold text-slate-800">{{ $log->penerima_nama }}</span>
                                <span class="block text-[11px] text-slate-600">{{ $log->tujuan_nomor }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-700">{{ ucwords(str_replace('_', ' ', $log->tipe_notifikasi)) }}</span>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-700 max-w-md">
                                <div class="whitespace-pre-line break-words">{{ $log->pesan }}</div>
                                @if($log->status === 'gagal' && $log->response_api)
                                    <div class="mt-1.5 text-[11px] text-rose-700 break-words">Keterangan: {{ $log->response_api }}</div>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $badgeStatus[$log->status]['kelas'] ?? 'bg-slate-100 text-slate-700' }}">{{ $badgeStatus[$log->status]['label'] ?? ucfirst($log->status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center">
                                @if($status)
                                    <p class="text-sm font-bold text-slate-800">Tidak ada log berstatus {{ $badgeStatus[$status]['label'] ?? ucfirst($status) }}</p>
                                    <p class="text-xs text-slate-600 mt-1">Coba tampilkan semua status.</p>
                                    <a href="{{ route('pengepul.wa_log.index') }}" class="mt-3 px-4 rounded-xl border border-[#14532d] text-[#14532d] text-xs font-bold min-h-11 inline-flex items-center justify-center">Tampilkan Semua</a>
                                @else
                                    <p class="text-sm font-bold text-slate-800">Belum ada log WhatsApp</p>
                                    <p class="text-xs text-slate-600 mt-1">Notifikasi yang tercatat akan tampil di sini.</p>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
            <div class="p-4 border-t border-slate-100">{{ $logs->links() }}</div>
        @endif
    </div>

    <!-- Kartu HP -->
    <div class="md:hidden space-y-3">
        @forelse($logs as $log)
            <div class="bg-white rounded-xl border border-slate-200/80 border-l-4 {{ $garisStatus[$log->status] ?? 'border-l-[#14532d]' }} shadow-xs p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-slate-800 break-words">{{ $log->penerima_nama }}</p>
                        <p class="text-[10px] text-slate-600">{{ $log->tujuan_nomor }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold shrink-0 {{ $badgeStatus[$log->status]['kelas'] ?? 'bg-slate-100 text-slate-700' }}">{{ $badgeStatus[$log->status]['label'] ?? ucfirst($log->status) }}</span>
                </div>
                <p class="text-[10px] text-slate-600 mt-2">{{ $log->created_at->format('d/m/Y H:i') }} &middot; {{ ucwords(str_replace('_', ' ', $log->tipe_notifikasi)) }}</p>
                <div class="mt-2 p-3 rounded-xl bg-[#f7faf7] border border-slate-100 text-xs text-slate-700 whitespace-pre-line break-words">{{ $log->pesan }}</div>
                @if($log->status === 'gagal' && $log->response_api)
                    <p class="mt-2 text-[11px] text-rose-700 break-words">Keterangan: {{ $log->response_api }}</p>
                @endif
            </div>
        @empty
            <div class="py-12 px-4 text-center bg-white rounded-xl border border-slate-200/80">
                @if($status)
                    <p class="text-sm font-bold text-slate-800">Tidak ada log berstatus {{ $badgeStatus[$status]['label'] ?? ucfirst($status) }}</p>
                    <p class="text-xs text-slate-600 mt-1">Coba tampilkan semua status.</p>
                    <a href="{{ route('pengepul.wa_log.index') }}" class="mt-3 px-4 rounded-xl border border-[#14532d] text-[#14532d] text-xs font-bold min-h-11 inline-flex items-center justify-center">Tampilkan Semua</a>
                @else
                    <p class="text-sm font-bold text-slate-800">Belum ada log WhatsApp</p>
                    <p class="text-xs text-slate-600 mt-1">Notifikasi yang tercatat akan tampil di sini.</p>
                @endif
            </div>
        @endforelse
        @if($logs->hasPages())
            <div class="p-3">{{ $logs->links() }}</div>
        @endif
    </div>

    <!-- Uji kirim -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-xs">
        <h4 class="font-bold text-sm text-slate-900">Uji Coba Kirim Pesan</h4>
        <p class="text-xs text-slate-600 mt-1 mb-4">
            @if($tokenConfigured)
                Kirim pesan uji coba untuk memastikan gateway bekerja.
            @else
                Uji coba ini hanya tercatat sebagai simulasi di log, tidak terkirim ke nomor tujuan.
            @endif
        </p>

        <form action="{{ route('pengepul.wa_log.test') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            @csrf
            <div>
                <label for="target_phone" class="block text-xs font-semibold text-slate-700 mb-1">Nomor WhatsApp Tujuan *</label>
                <input id="target_phone" type="text" name="target_phone" value="{{ old('target_phone') }}" placeholder="Contoh: 08123456789" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-400 text-base sm:text-xs focus:ring-2 focus:ring-[#15803d] min-h-11">
                @error('target_phone')
                    <p class="text-[11px] text-rose-700 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="recipient_name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Penerima *</label>
                <input id="recipient_name" type="text" name="recipient_name" value="{{ old('recipient_name') }}" placeholder="Contoh: Pak Penguji" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-400 text-base sm:text-xs focus:ring-2 focus:ring-[#15803d] min-h-11">
                @error('recipient_name')
                    <p class="text-[11px] text-rose-700 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="message" class="block text-xs font-semibold text-slate-700 mb-1">Isi Pesan Uji Coba *</label>
                <input id="message" type="text" name="message" value="{{ old('message', 'Halo, ini adalah pesan uji coba dari Sistem Informasi TaniKelola Bajuin.') }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-400 text-base sm:text-xs focus:ring-2 focus:ring-[#15803d] min-h-11">
                @error('message')
                    <p class="text-[11px] text-rose-700 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-[#eab308] hover:bg-[#facc15] text-[#1a2e22] font-extrabold text-xs shadow-md transition min-h-11 inline-flex items-center justify-center">
                    Kirim Uji Coba
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
