@extends('layouts.app')

@section('title', 'Ubah Komoditas')
@section('page_title', 'Ubah Data Komoditas')
@section('page_subtitle', 'Sesuaikan harga referensi pasar komoditas ' . $komoditas->nama_komoditas)

@section('content')
<div class="max-w-xl mx-auto">
    <div class="mb-4">
        <a href="{{ route('pengepul.komoditas.index') }}" aria-label="Kembali" title="Kembali" class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white hover:bg-slate-50 text-slate-800 border border-slate-200 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
    </div>
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
        <form action="{{ route('pengepul.komoditas.update', $komoditas) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Komoditas *</label>
                <input type="text" name="nama_komoditas" value="{{ old('nama_komoditas', $komoditas->nama_komoditas) }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500">
                @error('nama_komoditas') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori *</label>
                    <input type="text" name="kategori" value="{{ old('kategori', $komoditas->kategori) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500">
                    @error('kategori') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Satuan Timbangan *</label>
                    <input type="text" name="satuan" value="{{ old('satuan', $komoditas->satuan) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500">
                    @error('satuan') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Harga Beli Referensi Pasar (Rp) *</label>
                <input type="text" id="hargaDisplay" value="{{ number_format(old('harga_pasar_default', $komoditas->harga_pasar_default), 0, ',', '.') }}" required placeholder="0" oninput="formatHarga(this)"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500 font-bold text-emerald-800">
                @error('harga_pasar_default') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                <input type="hidden" name="harga_pasar_default" id="hargaInput" value="{{ old('harga_pasar_default', $komoditas->harga_pasar_default) }}">
                <span class="text-[11px] text-slate-400 mt-1 block">Harga ini akan otomatis muncul sebagai saran saat mencatat panen.</span>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan / Deskripsi</label>
                <textarea name="deskripsi" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-emerald-500">{{ old('deskripsi', $komoditas->deskripsi) }}</textarea>
                @error('deskripsi') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                <a href="{{ route('pengepul.komoditas.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20 transition">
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
