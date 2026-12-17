@extends('layouts.app')

@section('title', 'Ledger Petani - ' . $petani->nama_petani)
@section('page_title', 'Buku Kendali & Ledger Petani')
@section('page_subtitle', $petani->nama_petani . ' - Desa Bajuin, Tanah Laut')

@section('content')
@php
    // Kembali ke halaman sebelumnya (daftar petani / dashboard, dst).
    // Kalau tidak ada halaman sebelumnya yang aman, jatuh ke daftar petani.
    $previousUrl = url()->previous();
    $backUrl = route('pengepul.petani.index');
    if ($previousUrl && $previousUrl !== url()->current() && str_starts_with($previousUrl, url('/')) && !str_contains($previousUrl, '/create') && !str_contains($previousUrl, '/edit')) {
        $backUrl = $previousUrl;
    }
@endphp
<div class="space-y-4">

    <div>
        <a href="{{ $backUrl }}" aria-label="Kembali" title="Kembali" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white hover:bg-slate-50 text-slate-800 border border-slate-200 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
    </div>

    <!-- Top Petani Profile Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-4 sm:p-6 flex flex-col md:flex-row md:items-start justify-between gap-4 md:gap-6">
        <div class="flex-1 min-w-0">
            <div class="flex items-start space-x-4">
                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-[#14532d] text-white flex items-center justify-center font-extrabold text-xl sm:text-2xl shadow-lg shrink-0">
                    {{ substr($petani->nama_petani, 0, 1) }}
                </div>
                <div class="min-w-0">
                    <div class="flex items-center space-x-2 flex-wrap">
                        <h3 class="text-lg sm:text-xl font-extrabold text-slate-900">{{ $petani->nama_petani }}</h3>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $petani->status === 'aktif' ? 'bg-[#14532d]/10 text-[#14532d]' : 'bg-slate-100 text-slate-600' }}">
                            {{ strtoupper($petani->status) }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="mt-3 pt-2 border-t border-slate-100 divide-y divide-slate-100">
                <div class="flex gap-3 py-1">
                    <span class="w-32 shrink-0 pt-0.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">No. WhatsApp</span>
                    <span class="flex-1 min-w-0 text-xs font-bold text-[#14532d] break-words">{{ $petani->no_wa }}</span>
                </div>
                <div class="flex gap-3 py-1">
                    <span class="w-32 shrink-0 pt-0.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Lahan</span>
                    <span class="flex-1 min-w-0 text-xs font-bold text-slate-800 break-words">{{ $petani->luas_lahan ?? '-' }}</span>
                </div>
                <div class="flex gap-3 py-1">
                    <span class="w-32 shrink-0 pt-0.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Fokus Komoditas</span>
                    <span class="flex-1 min-w-0 text-xs font-bold text-slate-800 break-words">{{ $petani->komoditas_utama ?? '-' }}</span>
                </div>
                <div class="flex gap-3 py-1">
                    <span class="w-32 shrink-0 pt-0.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Alamat</span>
                    <span class="flex-1 min-w-0 text-xs font-bold text-slate-800 break-words">{{ $petani->alamat ?? 'Desa Bajuin' }}</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-2 md:w-80 shrink-0">
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $petani->no_wa) }}" target="_blank" class="px-3.5 py-2 rounded-xl bg-[#14532d]/10 hover:bg-[#14532d]/20 text-[#14532d] font-bold text-xs flex items-center justify-center space-x-1.5 transition">
                <span>Chat WhatsApp</span>
            </a>
            <a href="{{ route('pengepul.transaksi.create', ['petani_id' => $petani->id]) }}" class="px-3.5 py-2 rounded-xl bg-[#eab308] hover:bg-[#facc15] text-[#1a2e22] font-bold text-xs shadow-sm transition flex items-center justify-center text-center">
                + Catat Panen
            </a>
            <a href="{{ route('pengepul.modal.create', ['petani_id' => $petani->id]) }}" class="px-3.5 py-2 rounded-xl bg-[#14532d] hover:bg-[#166534] text-white font-bold text-xs shadow-sm transition flex items-center justify-center text-center">
                + Beri Modal
            </a>
            <a href="{{ route('pengepul.pembayaran.create', ['petani_id' => $petani->id]) }}" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-800 font-bold text-xs shadow-sm transition flex items-center justify-center text-center">
                + Bayar Tunai
            </a>
        </div>
    </div>

    <!-- 4 Summary Stat Cards for this Petani -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] sm:text-xs font-semibold text-slate-500 uppercase tracking-wider block">Total Modal Tani</span>
            <div class="text-base sm:text-xl font-extrabold text-slate-900 mt-1 whitespace-nowrap">
                Rp {{ number_format($petani->total_modal, 0, ',', '.') }}
            </div>
            <span class="text-[11px] text-slate-400 mt-0.5 block">{{ $petani->modals->count() }} kali pemberian modal</span>
        </div>

        <div class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] sm:text-xs font-semibold text-[#14532d] uppercase tracking-wider block">Potongan dari Panen</span>
            <div class="text-base sm:text-xl font-extrabold text-[#14532d] mt-1 whitespace-nowrap">
                Rp {{ number_format($petani->transaksiPanens->sum('potongan_kewajiban'), 0, ',', '.') }}
            </div>
            <span class="text-[11px] text-slate-400 mt-0.5 block">Dari {{ $petani->transaksiPanens->count() }} transaksi panen</span>
        </div>

        <div class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <span class="text-[11px] sm:text-xs font-semibold text-[#14532d] uppercase tracking-wider block">Pembayaran Tunai Kas</span>
            <div class="text-base sm:text-xl font-extrabold text-[#14532d] mt-1 whitespace-nowrap">
                Rp {{ number_format($petani->pembayaranKewajibans->sum('jumlah_bayar'), 0, ',', '.') }}
            </div>
            <span class="text-[11px] text-slate-400 mt-0.5 block">{{ $petani->pembayaranKewajibans->count() }} kali bayar langsung</span>
        </div>

        <div class="bg-white p-3 sm:p-4 rounded-2xl border border-rose-200 shadow-xs">
            <span class="text-[11px] sm:text-xs font-semibold text-rose-700 uppercase tracking-wider block">Sisa Kewajiban Saat Ini</span>
            <div class="text-base sm:text-2xl font-extrabold text-rose-600 mt-1 whitespace-nowrap">
                Rp {{ number_format($petani->sisa_kewajiban, 0, ',', '.') }}
            </div>
            <span class="text-[11px] text-rose-500 mt-0.5 block font-medium">
                {{ $petani->sisa_kewajiban == 0 ? 'Kewajiban telah LUNAS' : 'Wajib diselesaikan dari panen / kas' }}
            </span>
        </div>
    </div>

    <!-- Riwayat jadi kartu bertumpuk di HP (tanpa scroll kiri-kanan) -->
    <style>
        @media (max-width: 767px) {
            .riwayat-table thead { display: none; }
            .riwayat-table, .riwayat-table tbody, .riwayat-table tr, .riwayat-table td { display: block; width: 100%; }
            .riwayat-table tbody > tr { border: 1px solid #e2e8f0 !important; border-radius: 12px; padding: 10px 12px; margin-bottom: 10px; }
            .riwayat-table tbody > tr:hover { background: #fff; }
            .riwayat-table td { display: flex; justify-content: space-between; align-items: baseline; gap: 10px; padding: 2px 0; border: 0; text-align: right; font-size: 13px; }
            .riwayat-table td::before { content: attr(data-label); font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: .04em; text-align: left; flex-shrink: 0; }
            .riwayat-table td.kode, .riwayat-table td.rincian { display: block; text-align: left; }
            .riwayat-table td.kode::before, .riwayat-table td.rincian::before { display: block; margin-bottom: 2px; }
            .riwayat-table td.kosong { display: block; text-align: center; }
            .riwayat-table td.kosong::before { content: none; }
        }
    </style>

    <!-- History Tables with Tabs -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden" x-data="{ tab: 'panen' }">
        <!-- Tabs Header -->
        <div class="flex border-b border-slate-200 bg-slate-50/50 px-6 pt-3 overflow-x-auto">
            <button type="button" @click="tab = 'panen'" :class="tab === 'panen' ? 'border-[#14532d] text-[#14532d] font-bold bg-white' : 'border-transparent text-slate-500 hover:text-slate-700'" class="px-4 sm:px-5 py-2.5 sm:py-3 border-b-2 text-xs transition rounded-t-xl whitespace-nowrap shrink-0">
                <span class="sm:hidden">Panen ({{ $petani->transaksiPanens->count() }})</span><span class="hidden sm:inline">Riwayat Penjualan Hasil Panen ({{ $petani->transaksiPanens->count() }})</span>
            </button>
            <button type="button" @click="tab = 'modal'" :class="tab === 'modal' ? 'border-[#14532d] text-[#14532d] font-bold bg-white' : 'border-transparent text-slate-500 hover:text-slate-700'" class="px-4 sm:px-5 py-2.5 sm:py-3 border-b-2 text-xs transition rounded-t-xl whitespace-nowrap shrink-0">
                <span class="sm:hidden">Modal ({{ $petani->modals->count() }})</span><span class="hidden sm:inline">Riwayat Pemberian Modal ({{ $petani->modals->count() }})</span>
            </button>
            <button type="button" @click="tab = 'tunai'" :class="tab === 'tunai' ? 'border-[#14532d] text-[#14532d] font-bold bg-white' : 'border-transparent text-slate-500 hover:text-slate-700'" class="px-4 sm:px-5 py-2.5 sm:py-3 border-b-2 text-xs transition rounded-t-xl whitespace-nowrap shrink-0">
                <span class="sm:hidden">Tunai ({{ $petani->pembayaranKewajibans->count() }})</span><span class="hidden sm:inline">Riwayat Bayar Tunai ({{ $petani->pembayaranKewajibans->count() }})</span>
            </button>
        </div>

        <!-- Tab 1: Transaksi Panen -->
        <div x-show="tab === 'panen'" class="p-4 sm:p-6">
            <div>
                <table class="riwayat-table w-full text-left text-sm">
                    <thead class="text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                        <tr>
                            <th class="py-2.5">No. Transaksi & Tanggal</th>
                            <th class="py-2.5">Rincian Komoditas & Timbangan</th>
                            <th class="py-2.5 text-right">Nilai Bruto</th>
                            <th class="py-2.5 text-right">Potong Utang</th>
                            <th class="py-2.5 text-right">Uang Bersih Diterima</th>
                            <th class="py-2.5 text-right">Sisa Utang Akhir</th>
                            <th class="py-2.5 text-center">Nota</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($petani->transaksiPanens as $trx)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 font-semibold text-slate-900 kode" data-label="No. Transaksi">
                                    <a href="{{ route('pengepul.transaksi.show', $trx) }}" class="text-[#14532d] hover:underline">
                                        {{ $trx->nomor_transaksi }}
                                    </a>
                                    <span class="block text-xs text-slate-400 font-normal">
                                        {{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->translatedFormat('d M Y') }}
                                    </span>
                                </td>
                                <td class="py-3 text-xs text-slate-600 rincian" data-label="Rincian Komoditas">
                                    @foreach($trx->details as $d)
                                        <div class="py-1">
                                            <div class="flex items-baseline justify-between gap-2">
                                                <strong class="text-slate-800">{{ $d->komoditas->nama_komoditas }}</strong>
                                                <span class="font-bold text-slate-800 whitespace-nowrap">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</span>
                                            </div>
                                            <div class="text-slate-500">{{ rtrim(rtrim(number_format($d->jumlah_panen, 3, ',', '.'), '0'), ',') }} {{ $d->komoditas->satuan }} × Rp {{ number_format($d->harga_beli, 0, ',', '.') }}</div>
                                        </div>
                                    @endforeach
                                </td>
                                <td class="py-3 text-right font-medium text-slate-800" data-label="Nilai Bruto">
                                    Rp {{ number_format($trx->total_bruto, 0, ',', '.') }}
                                </td>
                                <td class="py-3 text-right font-bold text-rose-600" data-label="Potong Utang">
                                    -Rp {{ number_format($trx->potongan_kewajiban, 0, ',', '.') }}
                                </td>
                                <td class="py-3 text-right font-black text-[#14532d]" data-label="Uang Diterima">
                                    Rp {{ number_format($trx->uang_diterima_petani, 0, ',', '.') }}
                                </td>
                                <td class="py-3 text-right font-medium text-slate-600" data-label="Sisa Utang Akhir">
                                    Rp {{ number_format($trx->sisa_kewajiban_sesudah, 0, ',', '.') }}
                                </td>
                                <td class="py-3 text-center" data-label="Nota">
                                    <a href="{{ route('pengepul.transaksi.cetak', $trx) }}" target="_blank" class="px-2 py-1 rounded bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-slate-700">
                                        Cetak
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400 text-xs kosong">
                                    Belum ada transaksi hasil panen untuk petani ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tab 2: Riwayat Modal -->
        <div x-show="tab === 'modal'" class="p-4 sm:p-6" style="display:none;">
            <div>
                <table class="riwayat-table w-full text-left text-sm">
                    <thead class="text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                        <tr>
                            <th class="py-2.5">Kode & Tanggal</th>
                            <th class="py-2.5">Jenis Modal</th>
                            <th class="py-2.5">Kebutuhan</th>
                            <th class="py-2.5">Rincian Barang / Keperluan</th>
                            <th class="py-2.5 text-right">Nominal Modal</th>
                            <th class="py-2.5">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($petani->modals as $m)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 font-semibold text-slate-900 kode" data-label="Kode Modal">
                                    {{ $m->kode_modal }}
                                    <span class="block text-xs text-slate-400 font-normal">
                                        {{ \Carbon\Carbon::parse($m->tanggal_pemberian)->translatedFormat('d M Y') }}
                                    </span>
                                </td>
                                <td class="py-3" data-label="Jenis Modal">
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $m->jenis_modal === 'barang' ? 'bg-[#14532d]/10 text-[#14532d]' : 'bg-[#eab308]/15 text-[#92400e]' }}">
                                        {{ ucfirst($m->jenis_modal) }}
                                    </span>
                                </td>
                                <td class="py-3 font-medium text-slate-800 text-xs" data-label="Kebutuhan">
                                    {{ $m->kategori_kebutuhan }}
                                </td>
                                <td class="py-3 text-xs text-slate-600 rincian" data-label="Rincian Barang">
                                    {{ $m->rincian_barang ?? '-' }}
                                </td>
                                <td class="py-3 text-right font-extrabold text-slate-900" data-label="Nominal Modal">
                                    Rp {{ number_format($m->nominal, 0, ',', '.') }}
                                </td>
                                <td class="py-3 text-xs text-slate-400" data-label="Catatan">
                                    {{ $m->catatan ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400 text-xs kosong">
                                    Belum ada data pemberian modal.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tab 3: Riwayat Pembayaran Tunai -->
        <div x-show="tab === 'tunai'" class="p-4 sm:p-6" style="display:none;">
            <div>
                <table class="riwayat-table w-full text-left text-sm">
                    <thead class="text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                        <tr>
                            <th class="py-2.5">No. Kwitansi & Tanggal</th>
                            <th class="py-2.5">Metode Bayar</th>
                            <th class="py-2.5 text-right">Jumlah Bayar Tunai</th>
                            <th class="py-2.5 text-right">Sisa Kewajiban Akhir</th>
                            <th class="py-2.5">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($petani->pembayaranKewajibans as $b)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 font-semibold text-slate-900 kode" data-label="No. Kwitansi">
                                    {{ $b->kode_pembayaran }}
                                    <span class="block text-xs text-slate-400 font-normal">
                                        {{ \Carbon\Carbon::parse($b->tanggal_bayar)->translatedFormat('d M Y') }}
                                    </span>
                                </td>
                                <td class="py-3 text-xs font-medium text-slate-700" data-label="Metode Bayar">
                                    {{ $b->metode_bayar }}
                                </td>
                                <td class="py-3 text-right font-black text-[#14532d]" data-label="Jumlah Bayar">
                                    Rp {{ number_format($b->jumlah_bayar, 0, ',', '.') }}
                                </td>
                                <td class="py-3 text-right font-medium text-slate-600" data-label="Sisa Kewajiban Akhir">
                                    Rp {{ number_format($b->sisa_kewajiban_sesudah, 0, ',', '.') }}
                                </td>
                                <td class="py-3 text-xs text-slate-400" data-label="Catatan">
                                    {{ $b->catatan ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400 text-xs kosong">
                                    Belum ada catatan pembayaran tunai langsung di luar panen.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <a href="{{ $backUrl }}" class="w-full sm:w-auto px-4 py-2.5 sm:py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-800 border border-slate-200 text-xs font-bold transition flex items-center justify-center">
            &larr; Kembali
        </a>
    </div>

</div>

<!-- Alpine JS for Tabs -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endsection
