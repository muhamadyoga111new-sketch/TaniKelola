@extends('layouts.app')

@section('title', 'Komoditas Sayuran')
@section('page_title', 'Komoditas Sayuran')
@section('page_subtitle', $totalKomoditas . ' jenis komoditas sayuran mitra pengepul')

@section('content')
<div class="space-y-4 sm:space-y-6">

    {{-- Pencarian dan CTA tambah, pola halaman petani. --}}
    <div class="bg-white p-4 sm:p-5 rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-xs space-y-3 sm:space-y-0 sm:flex sm:items-center sm:justify-between sm:gap-4">
        <form method="GET" action="{{ route('pengepul.komoditas.index') }}" class="flex-1 max-w-md relative">
            <input aria-label="Cari komoditas" type="text" name="search" value="{{ $search }}" data-daftar-url="{{ route('pengepul.komoditas.index') }}" placeholder="Cari nama atau kategori komoditas..."
                class="w-full pl-9 pr-4 py-2 rounded-xl border border-slate-200 text-base sm:text-xs focus:ring-2 focus:ring-[#15803d] min-h-11">
            <svg aria-hidden="true" class="w-4 h-4 text-slate-500 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </form>

        <a href="{{ route('pengepul.komoditas.create') }}" class="w-full sm:w-auto inline-flex items-center justify-center space-x-2 px-4 py-2.5 rounded-xl bg-[#eab308] hover:bg-[#facc15] text-[#1a2e22] font-extrabold text-xs shadow-md transition min-h-11">
            <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Komoditas</span>
        </a>
    </div>

    <div id="daftarKomoditas" class="space-y-4 sm:space-y-6">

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
                                <span class="text-xs font-extrabold text-[#14532d]">Rp {{ number_format($k->harga_pasar_default, 0, ',', '.') }}</span>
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
                                @if($search)
                                    <p class="text-sm font-bold text-slate-800">Komoditas tidak ditemukan</p>
                                    <p class="text-xs text-slate-600 mt-1">Tidak ada komoditas yang cocok dengan pencarian &ldquo;{{ $search }}&rdquo;.</p>
                                    <a href="{{ route('pengepul.komoditas.index') }}" class="mt-4 inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-[#14532d] text-[#14532d] hover:bg-[#14532d]/5 font-extrabold text-xs transition min-h-11">Tampilkan Semua Komoditas</a>
                                @else
                                    <p class="text-sm font-bold text-slate-800">Belum ada komoditas</p>
                                    <p class="text-xs text-slate-600 mt-1">Tambahkan jenis sayuran yang dibeli dari petani mitra, lengkap dengan harga referensinya.</p>
                                    <a href="{{ route('pengepul.komoditas.create') }}" class="mt-4 inline-flex items-center justify-center space-x-2 px-4 py-2.5 rounded-xl bg-[#eab308] hover:bg-[#facc15] text-[#1a2e22] font-extrabold text-xs shadow-md transition min-h-11">
                                        <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        <span>Tambah Komoditas</span>
                                    </a>
                                @endif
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
                        <p class="text-[10px] text-slate-600">{{ $k->kategori }}</p>
                        @if($k->deskripsi)
                            <p class="text-[10px] text-slate-600 mt-1">{{ $k->deskripsi }}</p>
                        @endif
                    </div>
                    <div class="text-right shrink-0">
                        <span class="text-[10px] text-slate-600 block">Harga Referensi</span>
                        <span class="text-sm font-extrabold text-[#14532d]">Rp {{ number_format($k->harga_pasar_default, 0, ',', '.') }}</span>
                        <span class="text-[10px] text-slate-600">/{{ $k->satuan }}</span>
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
                @if($search)
                    <p class="text-sm font-bold text-slate-800">Komoditas tidak ditemukan</p>
                    <p class="text-xs text-slate-600 mt-1">Tidak ada komoditas yang cocok dengan pencarian &ldquo;{{ $search }}&rdquo;.</p>
                    <a href="{{ route('pengepul.komoditas.index') }}" class="mt-4 inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-[#14532d] text-[#14532d] font-extrabold text-xs transition min-h-11">Tampilkan Semua Komoditas</a>
                @else
                    <p class="text-sm font-bold text-slate-800">Belum ada komoditas</p>
                    <p class="text-xs text-slate-600 mt-1">Tambahkan jenis sayuran yang dibeli dari petani mitra, lengkap dengan harga referensinya.</p>
                    <a href="{{ route('pengepul.komoditas.create') }}" class="mt-4 inline-flex items-center justify-center space-x-2 px-4 py-2.5 rounded-xl bg-[#eab308] hover:bg-[#facc15] text-[#1a2e22] font-extrabold text-xs shadow-md transition min-h-11">
                        <svg aria-hidden="true" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Tambah Komoditas</span>
                    </a>
                @endif
            </div>
        @endforelse
    </div>

    </div>

</div>

    {{-- Pencarian langsung: mengetik menyaring daftar tanpa Enter dan tanpa
         reload. Hasil diambil dari URL daftar yang sama, hanya wadah daftar
         yang ditukar, jadi fokus dan kursor di kolom pencarian tidak hilang.
         Mengosongkan teks mengembalikan semua data lewat cara yang sama. --}}
    <script>
        (function () {
            var input = document.querySelector('input[name="search"][data-daftar-url]');
            var wadah = document.getElementById('daftarKomoditas');
            if (!input || !wadah || !window.fetch || !window.DOMParser) return;
            var form = input.closest('form');
            var timer = null;
            var urutan = 0;

            function urlUntuk(kata) {
                var url = new URL(input.dataset.daftarUrl, window.location.origin);
                if (kata) url.searchParams.set('search', kata);
                return url;
            }

            function saring() {
                var kata = input.value.trim();
                var nomor = ++urutan;
                var url = urlUntuk(kata);
                fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function (res) {
                        if (!res.ok) throw new Error('gagal');
                        return res.text();
                    })
                    .then(function (html) {
                        if (nomor !== urutan) return;
                        var doc = new DOMParser().parseFromString(html, 'text/html');
                        var baru = doc.getElementById('daftarKomoditas');
                        if (!baru) throw new Error('wadah tidak ditemukan');
                        wadah.innerHTML = baru.innerHTML;
                        window.history.replaceState(null, '', url.toString());
                    })
                    .catch(function () {
                        if (nomor !== urutan) return;
                        if (form) form.submit();
                    });
            }

            input.addEventListener('input', function () {
                clearTimeout(timer);
                timer = setTimeout(saring, 400);
            });

            // Form hapus di dalam daftar hasil tukar tidak terikat listener
            // dialog konfirmasi layout (diikat sekali saat halaman dimuat),
            // jadi submit-nya dicegat di sini pada fase capture. Berlaku juga
            // untuk form awal, dan stopPropagation mencegah dialog dobel.
            wadah.addEventListener('submit', function (e) {
                var formHapus = e.target.closest('form[data-konfirmasi-judul]');
                if (!formHapus || formHapus.dataset.konfirmasiDisetujui === '1') return;
                if (!window.konfirmasiHapus) return;
                e.preventDefault();
                e.stopPropagation();
                window.konfirmasiHapus({
                    judul: formHapus.dataset.konfirmasiJudul,
                    pesan: formHapus.dataset.konfirmasiPesan,
                    teksHapus: formHapus.dataset.konfirmasiTeks
                }).then(function (ok) {
                    if (!ok) return;
                    formHapus.dataset.konfirmasiDisetujui = '1';
                    formHapus.submit();
                });
            }, true);
        })();
    </script>
@endsection
