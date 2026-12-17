@extends('layouts.app')

@section('title', 'Komoditas Sayuran')
@section('page_title', 'Komoditas Sayuran')
@section('page_subtitle', $komoditas->count() . ' jenis komoditas sayuran mitra pengepul')

@section('content')
<div class="space-y-4 sm:space-y-6">

    {{-- Banner identitas: hijau tua solid, garis emas, CTA emas. --}}
    <div class="rounded-2xl bg-[#14532d] border-b-4 border-[#eab308] p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h3 class="font-bold text-base text-white">Daftar Komoditas Budidaya Petani</h3>
            <p class="text-xs text-white/80 mt-0.5 max-w-xl leading-relaxed">
                Harga referensi dipakai sebagai saran awal saat penimbangan panen dan dapat disesuaikan pada setiap transaksi.
            </p>
        </div>
        <a href="{{ route('pengepul.komoditas.create') }}" class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 px-4 py-2.5 rounded-xl bg-[#eab308] hover:bg-[#facc15] text-[#1a2e22] font-extrabold text-xs shadow-md transition shrink-0 min-h-11">
            <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Komoditas</span>
        </a>
    </div>

    {{-- Tabel laptop --}}
    <div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#14532d] border-b-2 border-[#eab308] text-[11px] font-bold uppercase tracking-wider text-white">
                    <tr>
                        <th class="py-3 px-4">Komoditas</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4 text-right">Harga Referensi</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($komoditas as $k)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3 px-4">
                                <span class="font-bold text-xs text-[#14532d]">{{ $k->nama_komoditas }}</span>
                                @if($k->deskripsi)
                                    <span class="block text-[11px] text-slate-600">{{ $k->deskripsi }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-600">{{ $k->kategori }}</td>
                            <td class="py-3 px-4 text-right">
                                <span class="text-sm font-extrabold text-[#14532d]">Rp {{ number_format($k->harga_pasar_default, 0, ',', '.') }}</span>
                                <span class="text-[11px] text-slate-600">/{{ $k->satuan }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('pengepul.komoditas.edit', $k) }}" class="px-4 py-2 rounded-lg border border-[#14532d] text-[#14532d] hover:bg-[#14532d]/5 text-xs font-bold min-h-11 inline-flex items-center justify-center">Ubah Harga</a>
                                    <form action="{{ route('pengepul.komoditas.destroy', $k) }}" method="POST" data-konfirmasi-judul="Hapus komoditas?" data-konfirmasi-pesan="Komoditas {{ $k->nama_komoditas }} akan dihapus. Komoditas yang sudah pernah dipakai di transaksi panen sebaiknya tidak dihapus.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Hapus {{ $k->nama_komoditas }}" class="px-4 py-2 rounded-lg border border-rose-300 text-rose-700 hover:bg-rose-50 text-xs font-bold min-h-11 inline-flex items-center justify-center">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 px-4 text-center">
                                <p class="text-sm font-bold text-slate-800">Belum ada komoditas</p>
                                <p class="text-xs text-slate-600 mt-1">Tambahkan jenis sayuran yang dibeli dari petani mitra, lengkap dengan harga referensinya.</p>
                                <a href="{{ route('pengepul.komoditas.create') }}" class="mt-4 inline-flex items-center justify-center space-x-2 px-4 py-2.5 rounded-xl bg-[#eab308] hover:bg-[#facc15] text-[#1a2e22] font-extrabold text-xs shadow-md transition min-h-11">
                                    <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    <span>Tambah Komoditas</span>
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Kartu HP --}}
    <div class="md:hidden space-y-3">
        @forelse($komoditas as $k)
            <div class="bg-white rounded-xl border border-slate-200/80 border-l-4 border-l-[#14532d] shadow-xs p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-bold text-[#14532d]">{{ $k->nama_komoditas }}</p>
                        <p class="text-[11px] text-slate-600">{{ $k->kategori }}</p>
                        @if($k->deskripsi)
                            <p class="text-[11px] text-slate-600 mt-1">{{ $k->deskripsi }}</p>
                        @endif
                    </div>
                    <div class="text-right shrink-0">
                        <span class="text-[10px] text-slate-600 block">Harga Referensi</span>
                        <span class="text-base font-extrabold text-[#14532d]">Rp {{ number_format($k->harga_pasar_default, 0, ',', '.') }}</span>
                        <span class="text-[11px] text-slate-600">/{{ $k->satuan }}</span>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 mt-3 pt-3 border-t border-slate-100">
                    <a href="{{ route('pengepul.komoditas.edit', $k) }}" class="px-4 py-2 rounded-lg border border-[#14532d] text-[#14532d] text-xs font-bold min-h-11 inline-flex items-center justify-center">Ubah Harga</a>
                    <form action="{{ route('pengepul.komoditas.destroy', $k) }}" method="POST" data-konfirmasi-judul="Hapus komoditas?" data-konfirmasi-pesan="Komoditas {{ $k->nama_komoditas }} akan dihapus. Komoditas yang sudah pernah dipakai di transaksi panen sebaiknya tidak dihapus.">
                        @csrf
                        @method('DELETE')
                        <button type="submit" aria-label="Hapus {{ $k->nama_komoditas }}" class="px-4 py-2 rounded-lg border border-rose-300 text-rose-700 text-xs font-bold min-h-11 inline-flex items-center justify-center">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="py-12 px-4 text-center bg-white rounded-xl border border-slate-200/80">
                <p class="text-sm font-bold text-slate-800">Belum ada komoditas</p>
                <p class="text-xs text-slate-600 mt-1">Tambahkan jenis sayuran yang dibeli dari petani mitra, lengkap dengan harga referensinya.</p>
                <a href="{{ route('pengepul.komoditas.create') }}" class="mt-4 inline-flex items-center justify-center space-x-2 px-4 py-2.5 rounded-xl bg-[#eab308] hover:bg-[#facc15] text-[#1a2e22] font-extrabold text-xs shadow-md transition min-h-11">
                    <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Tambah Komoditas</span>
                </a>
            </div>
        @endforelse
    </div>

</div>
@endsection
