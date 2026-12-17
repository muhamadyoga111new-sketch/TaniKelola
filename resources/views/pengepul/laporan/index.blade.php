@extends('layouts.app')

@section('title', 'Laporan & Rekap')
@section('page_title', 'Laporan & Rekap')
@section('page_subtitle', 'Rekapitulasi kewajiban, penjualan, dan pemberian modal')

@section('content')
@php
    $filterAktif = request()->filled('petani_id') || request()->filled('start_date') || request()->filled('end_date');

    // Total ringkasan dihitung dari data yang sama dengan tabel di bawah.
    if ($jenisLaporan === 'kewajiban') {
        $sumModal = $dataLaporan->sum('total_modal');
        $sumPotongan = $dataLaporan->sum(fn ($row) => $row->transaksiPanens->sum('potongan_kewajiban'));
        $sumTunai = $dataLaporan->sum(fn ($row) => $row->pembayaranKewajibans->sum('jumlah_bayar'));
        $sumSisa = $dataLaporan->sum('sisa_kewajiban');
    } elseif ($jenisLaporan === 'transaksi') {
        $sumBruto = $dataLaporan->sum('total_bruto');
        $sumPotong = $dataLaporan->sum('potongan_kewajiban');
        $sumBersih = $dataLaporan->sum('uang_diterima_petani');
    } else {
        $sumModalLap = $dataLaporan->sum('nominal');
    }
@endphp
<div class="space-y-4 sm:space-y-6">

    {{-- Banner identitas: hijau tua solid, garis emas, judul mengikuti jenis laporan. --}}
    <div class="rounded-2xl bg-[#14532d] border-b-4 border-[#eab308] p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-bold text-base text-white">
                @if($jenisLaporan === 'kewajiban')
                    Laporan Rekapitulasi Kewajiban & Piutang Petani
                @elseif($jenisLaporan === 'transaksi')
                    Laporan Rekapitulasi Penjualan Panen
                @else
                    Laporan Rekapitulasi Pemberian Modal Tani
                @endif
            </h3>
            <p class="text-xs text-white/80 mt-0.5 max-w-xl leading-relaxed">
                @if($jenisLaporan === 'kewajiban')
                    Sisa kewajiban petani mitra
                @elseif($jenisLaporan === 'transaksi')
                    Transaksi penjualan panen pada periode {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
                @else
                    Pemberian modal tani pada periode {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
                @endif
            </p>
        </div>
        <div class="flex gap-2 w-full sm:w-auto shrink-0">
            <a href="{{ route('pengepul.laporan.cetak', request()->query()) }}" class="flex-1 sm:flex-none inline-flex items-center justify-center space-x-2 px-4 py-2.5 rounded-xl bg-white hover:bg-[#e8f3ec] text-[#14532d] font-bold text-xs transition min-h-11 whitespace-nowrap">
                <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak</span>
            </a>
            <a href="{{ route('pengepul.laporan.pdf', request()->query()) }}" class="flex-1 sm:flex-none inline-flex items-center justify-center space-x-2 px-4 py-2.5 rounded-xl bg-[#eab308] hover:bg-[#facc15] text-[#14532d] font-extrabold text-xs shadow-md transition min-h-11 whitespace-nowrap">
                <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Unduh PDF</span>
            </a>
        </div>
    </div>

    {{-- Filter --}}
    <div class="bg-white p-4 sm:p-6 rounded-2xl border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('pengepul.laporan.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
            <div>
                <label for="jenis" class="block text-xs font-semibold text-slate-700 mb-1">Jenis Laporan *</label>
                <select id="jenis" name="jenis" onchange="this.form.submit()" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-400 text-base sm:text-xs focus:ring-2 focus:ring-[#15803d] font-medium min-h-11">
                    <option value="kewajiban" {{ $jenisLaporan === 'kewajiban' ? 'selected' : '' }}>Rekap Kewajiban & Piutang Petani</option>
                    <option value="transaksi" {{ $jenisLaporan === 'transaksi' ? 'selected' : '' }}>Rekap Transaksi Penjualan Panen</option>
                    <option value="modal" {{ $jenisLaporan === 'modal' ? 'selected' : '' }}>Rekap Pemberian Modal Tani</option>
                </select>
            </div>

            @if($jenisLaporan !== 'kewajiban')
                <div>
                    <label for="start_date" class="block text-xs font-semibold text-slate-700 mb-1">Dari Tanggal</label>
                    <input id="start_date" type="date" name="start_date" value="{{ $startDate }}" onchange="this.form.submit()" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-400 text-base sm:text-xs focus:ring-2 focus:ring-[#15803d] min-h-11">
                </div>

                <div>
                    <label for="end_date" class="block text-xs font-semibold text-slate-700 mb-1">Sampai Tanggal</label>
                    <input id="end_date" type="date" name="end_date" value="{{ $endDate }}" onchange="this.form.submit()" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-400 text-base sm:text-xs focus:ring-2 focus:ring-[#15803d] min-h-11">
                </div>
            @else
                <div class="sm:col-span-2">
                    <label for="petani_id" class="block text-xs font-semibold text-slate-700 mb-1">Filter Petani Spesifik</label>
                    <select id="petani_id" name="petani_id" onchange="this.form.submit()" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-400 text-base sm:text-xs focus:ring-2 focus:ring-[#15803d] min-h-11">
                        <option value="">Semua Petani Mitra</option>
                        @foreach($petanis as $p)
                            <option value="{{ $p->id }}" {{ $petaniId == $p->id ? 'selected' : '' }}>
                                {{ $p->nama_petani }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
        </form>
    </div>

    {{-- Strip ringkasan total --}}
    @if($jenisLaporan === 'kewajiban')
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs grid grid-cols-2 lg:grid-cols-4">
            <div class="p-4 border-l-4 border-[#14532d]">
                <span class="text-[10px] sm:text-xs text-slate-600 font-bold uppercase tracking-wider">Total Modal</span>
                <div class="text-base sm:text-lg font-extrabold text-slate-900 mt-0.5">Rp {{ number_format($sumModal, 0, ',', '.') }}</div>
            </div>
            <div class="p-4 border-l-4 border-[#15803d]">
                <span class="text-[10px] sm:text-xs text-slate-600 font-bold uppercase tracking-wider">Potongan Panen</span>
                <div class="text-base sm:text-lg font-extrabold text-[#15803d] mt-0.5">Rp {{ number_format($sumPotongan, 0, ',', '.') }}</div>
            </div>
            <div class="p-4 border-l-4 border-[#15803d]">
                <span class="text-[10px] sm:text-xs text-slate-600 font-bold uppercase tracking-wider">Bayar Tunai</span>
                <div class="text-base sm:text-lg font-extrabold text-[#15803d] mt-0.5">Rp {{ number_format($sumTunai, 0, ',', '.') }}</div>
            </div>
            <div class="p-4 border-l-4 border-rose-700">
                <span class="text-[10px] sm:text-xs text-slate-600 font-bold uppercase tracking-wider">Sisa Kewajiban</span>
                <div class="text-base sm:text-lg font-extrabold text-rose-700 mt-0.5">Rp {{ number_format($sumSisa, 0, ',', '.') }}</div>
            </div>
        </div>
    @elseif($jenisLaporan === 'transaksi')
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
            <div class="p-4 border-l-4 border-[#14532d]">
                <span class="text-[10px] sm:text-xs text-slate-600 font-bold uppercase tracking-wider">Nilai Bruto</span>
                <div class="text-base sm:text-lg font-extrabold text-slate-900 mt-0.5">Rp {{ number_format($sumBruto, 0, ',', '.') }}</div>
            </div>
            <div class="p-4 border-l-4 border-rose-700">
                <span class="text-[10px] sm:text-xs text-slate-600 font-bold uppercase tracking-wider">Potongan Utang</span>
                <div class="text-base sm:text-lg font-extrabold text-rose-700 mt-0.5">-Rp {{ number_format($sumPotong, 0, ',', '.') }}</div>
            </div>
            <div class="p-4 border-l-4 border-[#15803d]">
                <span class="text-[10px] sm:text-xs text-slate-600 font-bold uppercase tracking-wider">Uang Diterima Petani</span>
                <div class="text-base sm:text-lg font-extrabold text-[#15803d] mt-0.5">Rp {{ number_format($sumBersih, 0, ',', '.') }}</div>
            </div>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs grid grid-cols-2">
            <div class="p-4 border-l-4 border-[#14532d]">
                <span class="text-[10px] sm:text-xs text-slate-600 font-bold uppercase tracking-wider">Total Modal Diberikan</span>
                <div class="text-base sm:text-lg font-extrabold text-slate-900 mt-0.5">Rp {{ number_format($sumModalLap, 0, ',', '.') }}</div>
            </div>
            <div class="p-4 border-l-4 border-[#15803d]">
                <span class="text-[10px] sm:text-xs text-slate-600 font-bold uppercase tracking-wider">Jumlah Pemberian</span>
                <div class="text-base sm:text-lg font-extrabold text-[#15803d] mt-0.5">{{ $dataLaporan->count() }} catatan</div>
            </div>
        </div>
    @endif

    {{-- Tabel laptop --}}
    <div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            @if($jenisLaporan === 'kewajiban')
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#14532d] border-b-2 border-[#eab308] text-[11px] font-bold uppercase tracking-wider text-white">
                        <tr>
                            <th class="py-3 px-4">No.</th>
                            <th class="py-3 px-4">Petani Mitra</th>
                            <th class="py-3 px-4">No. WhatsApp</th>
                            <th class="py-3 px-4 text-right">Total Modal Diterima</th>
                            <th class="py-3 px-4 text-right">Potongan Panen</th>
                            <th class="py-3 px-4 text-right">Bayar Tunai</th>
                            <th class="py-3 px-4 text-right">Total Terbayar</th>
                            <th class="py-3 px-4 text-right">Sisa Kewajiban</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($dataLaporan as $i => $row)
                            @php
                                $potonganPanen = $row->transaksiPanens->sum('potongan_kewajiban');
                                $bayarTunai = $row->pembayaranKewajibans->sum('jumlah_bayar');
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-4 text-slate-600 text-xs">{{ $i + 1 }}</td>
                                <td class="py-3 px-4 font-bold text-xs text-[#14532d]">{{ $row->nama_petani }}</td>
                                <td class="py-3 px-4 text-xs text-slate-600">{{ $row->no_wa }}</td>
                                <td class="py-3 px-4 text-right text-xs font-medium">Rp {{ number_format($row->total_modal, 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-right text-xs font-medium text-[#15803d]">Rp {{ number_format($potonganPanen, 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-right text-xs font-medium text-[#15803d]">Rp {{ number_format($bayarTunai, 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-right text-xs font-bold text-slate-800">Rp {{ number_format($row->total_terbayar, 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-right text-xs font-black {{ $row->sisa_kewajiban > 0 ? 'text-rose-700' : 'text-[#15803d]' }}">Rp {{ number_format($row->sisa_kewajiban, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-12 px-4 text-center">
                                    @if($filterAktif)
                                        <p class="text-sm font-bold text-slate-800">Tidak ada hasil untuk filter ini</p>
                                        <p class="text-xs text-slate-600 mt-1">Petani yang dipilih tidak ditemukan pada data kewajiban.</p>
                                        <a href="{{ route('pengepul.laporan.index') }}" class="mt-4 inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-[#14532d] text-[#14532d] font-bold text-xs transition min-h-11">Reset Filter</a>
                                    @else
                                        <p class="text-sm font-bold text-slate-800">Belum ada data petani</p>
                                        <p class="text-xs text-slate-600 mt-1">Kewajiban petani akan tampil di sini setelah petani dan modalnya tercatat.</p>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-slate-100 font-bold text-xs border-t-2 border-slate-300">
                        <tr>
                            <td colspan="3" class="py-3 px-4 text-slate-700">TOTAL KESELURUHAN:</td>
                            <td class="py-3 px-4 text-right text-slate-900">Rp {{ number_format($sumModal, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-right text-[#14532d]">Rp {{ number_format($sumPotongan, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-right text-[#14532d]">Rp {{ number_format($sumTunai, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-right text-slate-900">Rp {{ number_format($sumPotongan + $sumTunai, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-right text-rose-700 font-black">Rp {{ number_format($sumSisa, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            @elseif($jenisLaporan === 'transaksi')
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#14532d] border-b-2 border-[#eab308] text-[11px] font-bold uppercase tracking-wider text-white">
                        <tr>
                            <th class="py-3 px-4">No. Transaksi & Tanggal</th>
                            <th class="py-3 px-4">Petani</th>
                            <th class="py-3 px-4">Rincian Komoditas</th>
                            <th class="py-3 px-4 text-right">Nilai Bruto</th>
                            <th class="py-3 px-4 text-right">Potongan Utang</th>
                            <th class="py-3 px-4 text-right">Uang Diterima Petani</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($dataLaporan as $trx)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-4 text-xs font-semibold text-slate-900">
                                    {{ $trx->nomor_transaksi }}
                                    <span class="block text-[11px] text-slate-600 font-normal">{{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->translatedFormat('d M Y') }}</span>
                                </td>
                                <td class="py-3 px-4 text-xs font-bold text-[#14532d]">{{ $trx->petani->nama_petani }}</td>
                                <td class="py-3 px-4 text-xs text-slate-600">
                                    @foreach($trx->details as $d)
                                        <div>{{ $d->komoditas->nama_komoditas }}: {{ rtrim(rtrim(number_format($d->jumlah_panen, 3, ',', '.'), '0'), ',') }} {{ $d->komoditas->satuan }} × Rp {{ number_format($d->harga_beli, 0, ',', '.') }}</div>
                                    @endforeach
                                </td>
                                <td class="py-3 px-4 text-right text-xs font-medium">Rp {{ number_format($trx->total_bruto, 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-right text-xs font-bold text-rose-700">-Rp {{ number_format($trx->potongan_kewajiban, 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-right text-xs font-black text-[#15803d]">Rp {{ number_format($trx->uang_diterima_petani, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 px-4 text-center">
                                    @if($filterAktif)
                                        <p class="text-sm font-bold text-slate-800">Tidak ada hasil untuk filter ini</p>
                                        <p class="text-xs text-slate-600 mt-1">Tidak ada transaksi panen pada rentang tanggal yang dipilih.</p>
                                        <a href="{{ route('pengepul.laporan.index') }}" class="mt-4 inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-[#14532d] text-[#14532d] font-bold text-xs transition min-h-11">Reset Filter</a>
                                    @else
                                        <p class="text-sm font-bold text-slate-800">Belum ada transaksi panen</p>
                                        <p class="text-xs text-slate-600 mt-1">Transaksi panen yang tercatat akan tampil di sini.</p>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-slate-100 font-bold text-xs border-t-2 border-slate-300">
                        <tr>
                            <td colspan="3" class="py-3 px-4 text-slate-700">TOTAL:</td>
                            <td class="py-3 px-4 text-right text-slate-900">Rp {{ number_format($sumBruto, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-right text-rose-700">-Rp {{ number_format($sumPotong, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-right text-[#14532d] font-black">Rp {{ number_format($sumBersih, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            @else
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#14532d] border-b-2 border-[#eab308] text-[11px] font-bold uppercase tracking-wider text-white">
                        <tr>
                            <th class="py-3 px-4">Kode & Tanggal</th>
                            <th class="py-3 px-4">Petani Penerima</th>
                            <th class="py-3 px-4">Bentuk & Kategori</th>
                            <th class="py-3 px-4">Rincian Barang / Keperluan</th>
                            <th class="py-3 px-4 text-right">Nominal Modal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($dataLaporan as $m)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3 px-4 text-xs font-semibold text-slate-900">
                                    {{ $m->kode_modal }}
                                    <span class="block text-[11px] text-slate-600 font-normal">{{ \Carbon\Carbon::parse($m->tanggal_pemberian)->translatedFormat('d M Y') }}</span>
                                </td>
                                <td class="py-3 px-4 text-xs font-bold text-[#14532d]">{{ $m->petani->nama_petani }}</td>
                                <td class="py-3 px-4 text-xs">
                                    <span class="font-bold block">{{ ucfirst($m->jenis_modal) }}</span>
                                    <span class="text-slate-600">{{ $m->kategori_kebutuhan }}</span>
                                </td>
                                <td class="py-3 px-4 text-xs text-slate-600">{{ $m->rincian_barang ?? '-' }}</td>
                                <td class="py-3 px-4 text-right text-xs font-extrabold text-slate-900">Rp {{ number_format($m->nominal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 px-4 text-center">
                                    @if($filterAktif)
                                        <p class="text-sm font-bold text-slate-800">Tidak ada hasil untuk filter ini</p>
                                        <p class="text-xs text-slate-600 mt-1">Tidak ada pemberian modal pada rentang tanggal yang dipilih.</p>
                                        <a href="{{ route('pengepul.laporan.index') }}" class="mt-4 inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-[#14532d] text-[#14532d] font-bold text-xs transition min-h-11">Reset Filter</a>
                                    @else
                                        <p class="text-sm font-bold text-slate-800">Belum ada pemberian modal</p>
                                        <p class="text-xs text-slate-600 mt-1">Pemberian modal yang tercatat akan tampil di sini.</p>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-slate-100 font-bold text-xs border-t-2 border-slate-300">
                        <tr>
                            <td colspan="4" class="py-3 px-4 text-slate-700">TOTAL MODAL DIBERIKAN:</td>
                            <td class="py-3 px-4 text-right text-slate-900 font-black">Rp {{ number_format($sumModalLap, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            @endif
        </div>
    </div>

    {{-- Kartu HP --}}
    <div class="md:hidden space-y-3">
        @if($jenisLaporan === 'kewajiban')
            @forelse($dataLaporan as $row)
                @php
                    $potonganPanen = $row->transaksiPanens->sum('potongan_kewajiban');
                    $bayarTunai = $row->pembayaranKewajibans->sum('jumlah_bayar');
                @endphp
                <div class="bg-white rounded-xl border border-slate-200/80 border-l-4 border-l-[#14532d] shadow-xs p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold text-[#14532d]">{{ $row->nama_petani }}</p>
                            <p class="text-[10px] text-slate-600">{{ $row->no_wa }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-[10px] text-slate-600 block">Sisa Kewajiban</span>
                            <span class="text-sm font-extrabold {{ $row->sisa_kewajiban > 0 ? 'text-rose-700' : 'text-[#15803d]' }}">Rp {{ number_format($row->sisa_kewajiban, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <dl class="mt-3 pt-3 border-t border-slate-100 space-y-1 text-xs">
                        <div class="flex justify-between gap-3"><dt class="text-slate-600">Total Modal Diterima</dt><dd class="font-semibold">Rp {{ number_format($row->total_modal, 0, ',', '.') }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-slate-600">Potongan Panen</dt><dd class="font-semibold text-[#15803d]">Rp {{ number_format($potonganPanen, 0, ',', '.') }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-slate-600">Bayar Tunai</dt><dd class="font-semibold text-[#15803d]">Rp {{ number_format($bayarTunai, 0, ',', '.') }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-slate-600">Total Terbayar</dt><dd class="font-bold">Rp {{ number_format($row->total_terbayar, 0, ',', '.') }}</dd></div>
                    </dl>
                </div>
            @empty
                <div class="py-12 px-4 text-center bg-white rounded-xl border border-slate-200/80">
                    @if($filterAktif)
                        <p class="text-sm font-bold text-slate-800">Tidak ada hasil untuk filter ini</p>
                        <p class="text-xs text-slate-600 mt-1">Petani yang dipilih tidak ditemukan pada data kewajiban.</p>
                        <a href="{{ route('pengepul.laporan.index') }}" class="mt-4 inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-[#14532d] text-[#14532d] font-bold text-xs transition min-h-11">Reset Filter</a>
                    @else
                        <p class="text-sm font-bold text-slate-800">Belum ada data petani</p>
                        <p class="text-xs text-slate-600 mt-1">Kewajiban petani akan tampil di sini setelah petani dan modalnya tercatat.</p>
                    @endif
                </div>
            @endforelse
        @elseif($jenisLaporan === 'transaksi')
            @forelse($dataLaporan as $trx)
                <div class="bg-white rounded-xl border border-slate-200/80 border-l-4 border-l-[#14532d] shadow-xs p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold text-[#14532d]">{{ $trx->petani->nama_petani }}</p>
                            <p class="text-[10px] text-slate-600">{{ $trx->nomor_transaksi }} · {{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->translatedFormat('d M Y') }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-[10px] text-slate-600 block">Uang Diterima</span>
                            <span class="text-sm font-extrabold text-[#15803d]">Rp {{ number_format($trx->uang_diterima_petani, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-slate-100 text-xs text-slate-600 space-y-0.5">
                        @foreach($trx->details as $d)
                            <div>{{ $d->komoditas->nama_komoditas }}: {{ rtrim(rtrim(number_format($d->jumlah_panen, 3, ',', '.'), '0'), ',') }} {{ $d->komoditas->satuan }} × Rp {{ number_format($d->harga_beli, 0, ',', '.') }}</div>
                        @endforeach
                    </div>
                    <dl class="mt-3 pt-3 border-t border-slate-100 space-y-1 text-xs">
                        <div class="flex justify-between gap-3"><dt class="text-slate-600">Nilai Bruto</dt><dd class="font-semibold">Rp {{ number_format($trx->total_bruto, 0, ',', '.') }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-slate-600">Potongan Utang</dt><dd class="font-semibold text-rose-700">-Rp {{ number_format($trx->potongan_kewajiban, 0, ',', '.') }}</dd></div>
                    </dl>
                </div>
            @empty
                <div class="py-12 px-4 text-center bg-white rounded-xl border border-slate-200/80">
                    @if($filterAktif)
                        <p class="text-sm font-bold text-slate-800">Tidak ada hasil untuk filter ini</p>
                        <p class="text-xs text-slate-600 mt-1">Tidak ada transaksi panen pada rentang tanggal yang dipilih.</p>
                        <a href="{{ route('pengepul.laporan.index') }}" class="mt-4 inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-[#14532d] text-[#14532d] font-bold text-xs transition min-h-11">Reset Filter</a>
                    @else
                        <p class="text-sm font-bold text-slate-800">Belum ada transaksi panen</p>
                        <p class="text-xs text-slate-600 mt-1">Transaksi panen yang tercatat akan tampil di sini.</p>
                    @endif
                </div>
            @endforelse
        @else
            @forelse($dataLaporan as $m)
                <div class="bg-white rounded-xl border border-slate-200/80 border-l-4 border-l-[#14532d] shadow-xs p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold text-[#14532d]">{{ $m->petani->nama_petani }}</p>
                            <p class="text-[10px] text-slate-600">{{ $m->kode_modal }} · {{ \Carbon\Carbon::parse($m->tanggal_pemberian)->translatedFormat('d M Y') }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-[10px] text-slate-600 block">Nominal Modal</span>
                            <span class="text-sm font-extrabold text-[#14532d]">Rp {{ number_format($m->nominal, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <dl class="mt-3 pt-3 border-t border-slate-100 space-y-1 text-xs">
                        <div class="flex justify-between gap-3"><dt class="text-slate-600">Bentuk</dt><dd class="font-semibold">{{ ucfirst($m->jenis_modal) }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-slate-600">Kategori</dt><dd class="font-semibold">{{ $m->kategori_kebutuhan }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-slate-600">Rincian</dt><dd class="font-semibold text-right">{{ $m->rincian_barang ?? '-' }}</dd></div>
                    </dl>
                </div>
            @empty
                <div class="py-12 px-4 text-center bg-white rounded-xl border border-slate-200/80">
                    @if($filterAktif)
                        <p class="text-sm font-bold text-slate-800">Tidak ada hasil untuk filter ini</p>
                        <p class="text-xs text-slate-600 mt-1">Tidak ada pemberian modal pada rentang tanggal yang dipilih.</p>
                        <a href="{{ route('pengepul.laporan.index') }}" class="mt-4 inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-[#14532d] text-[#14532d] font-bold text-xs transition min-h-11">Reset Filter</a>
                    @else
                        <p class="text-sm font-bold text-slate-800">Belum ada pemberian modal</p>
                        <p class="text-xs text-slate-600 mt-1">Pemberian modal yang tercatat akan tampil di sini.</p>
                    @endif
                </div>
            @endforelse
        @endif
    </div>

</div>
@endsection
