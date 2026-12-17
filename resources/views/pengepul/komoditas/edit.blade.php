@extends('layouts.app')

@section('title', 'Ubah Komoditas')
@section('page_title', 'Ubah Data Komoditas')
@section('page_subtitle', 'Sesuaikan harga referensi pasar komoditas ' . $komoditas->nama_komoditas)

@section('back_button')
    <a href="{{ route('pengepul.komoditas.index') }}" aria-label="Kembali" title="Kembali" class="shrink-0 -ml-2 w-11 h-11 inline-flex items-center justify-center rounded-xl text-slate-800 hover:bg-slate-50 transition">
        <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
@endsection

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
        <form action="{{ route('pengepul.komoditas.update', $komoditas) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="nama_komoditas" class="block text-xs font-semibold text-slate-700 mb-1">Nama Komoditas *</label>
                <input id="nama_komoditas" type="text" name="nama_komoditas" value="{{ old('nama_komoditas', $komoditas->nama_komoditas) }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d] focus:border-transparent">
                @error('nama_komoditas') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="kategori" class="block text-xs font-semibold text-slate-700 mb-1">Kategori *</label>
                    <input id="kategori" type="text" name="kategori" value="{{ old('kategori', $komoditas->kategori) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d] focus:border-transparent">
                    @error('kategori') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="satuan" class="block text-xs font-semibold text-slate-700 mb-1">Satuan Timbangan *</label>
                    <input id="satuan" type="text" name="satuan" value="{{ old('satuan', $komoditas->satuan) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d] focus:border-transparent">
                    @error('satuan') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="hargaDisplay" class="block text-xs font-semibold text-slate-700 mb-1">Harga Beli Referensi Pasar (Rp) *</label>
                <input type="text" id="hargaDisplay" value="{{ number_format(old('harga_pasar_default', $komoditas->harga_pasar_default), 0, ',', '.') }}" required placeholder="0" oninput="formatHarga(this)"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d] focus:border-transparent font-bold text-[#14532d]">
                @error('harga_pasar_default') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
                <input type="hidden" name="harga_pasar_default" id="hargaInput" value="{{ old('harga_pasar_default', $komoditas->harga_pasar_default) }}">
                <span class="text-[11px] text-slate-600 mt-1 block">Harga ini akan otomatis muncul sebagai saran saat mencatat panen.</span>
            </div>

            <div>
                <label for="deskripsi" class="block text-xs font-semibold text-slate-700 mb-1">Keterangan / Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d] focus:border-transparent">{{ old('deskripsi', $komoditas->deskripsi) }}</textarea>
                @error('deskripsi') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-[#eab308] hover:bg-[#facc15] text-[#1a2e22] text-xs font-extrabold shadow-md transition min-h-11 inline-flex items-center justify-center">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Harga tampil dengan titik ribuan (10.000), yang dikirim ke server tetap angka polos.
    function formatHarga(el) {
        const clean = el.value.replace(/[^0-9]/g, '');
        if (clean === '') {
            document.getElementById('hargaInput').value = '';
            el.value = '';
            return;
        }
        const number = parseInt(clean, 10);
        document.getElementById('hargaInput').value = number;
        el.value = number.toLocaleString('id-ID');
    }
</script>
@endpush
