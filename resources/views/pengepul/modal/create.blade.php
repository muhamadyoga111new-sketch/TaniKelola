@extends('layouts.app')

@section('title', 'Pemberian Modal Petani')
@section('page_title', 'Catat Pemberian Modal Tani')
@section('page_subtitle', 'Mencatat pemberian bahan atau uang kebutuhan budidaya yang menambah kewajiban petani')

@php
    // Kembali ke halaman asal: detail petani, beranda, atau halaman pengepul
    // tempat tombol + Catat ditekan. Parameter 'dari' hanya diterima bila
    // berupa path internal pengepul, bukan URL bebas.
    $dari = request('dari');
    $backUrl = $selectedPetaniId
        ? route('pengepul.petani.show', $selectedPetaniId)
        : ($dari === 'beranda'
            ? route('pengepul.dashboard')
            : (is_string($dari) && $dari !== request()->path() && preg_match('#^pengepul/[a-z0-9\-/]*$#', $dari) ? url('/' . $dari) : route('pengepul.modal.index')));
@endphp

@section('back_button')
    <a href="{{ $backUrl }}" aria-label="Kembali" title="Kembali" class="shrink-0 -ml-2 w-11 h-11 inline-flex items-center justify-center rounded-xl text-slate-800 hover:bg-slate-50 transition">
        <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
        <form action="{{ route('pengepul.modal.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="kode_modal" class="block text-xs font-semibold text-slate-700 mb-1">Nomor Bukti Modal *</label>
                    <input id="kode_modal" type="text" name="kode_modal" value="{{ old('kode_modal', $kodeOtomatis) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d] focus:border-transparent bg-slate-50 font-mono font-bold">
                    @error('kode_modal') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tanggal_pemberian" class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Pemberian *</label>
                    <input id="tanggal_pemberian" type="date" name="tanggal_pemberian" value="{{ old('tanggal_pemberian', date('Y-m-d')) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d] focus:border-transparent">
                    @error('tanggal_pemberian') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="petaniSelect" class="block text-xs font-semibold text-slate-700 mb-1">Pilih Petani Penerima Modal *</label>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 rounded-2xl bg-[#f7faf7] border border-slate-200">
                    <div class="md:col-span-2">
                        <select data-dropdown-custom name="petani_id" id="petaniSelect" required onchange="updatePetaniInfo()"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d] focus:border-transparent bg-white">
                            <option value="">Pilih Petani Binaan</option>
                            @foreach($petanis as $p)
                                <option value="{{ $p->id }}"
                                    data-kewajiban="{{ $p->sisa_kewajiban }}"
                                    data-wa="{{ $p->no_wa }}"
                                    {{ (old('petani_id', $selectedPetaniId) == $p->id) ? 'selected' : '' }}>
                                    {{ $p->nama_petani }}
                                </option>
                            @endforeach
                        </select>
                        @error('petani_id') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="p-3 bg-white rounded-xl border border-slate-200 border-l-4 border-l-rose-500 flex flex-col justify-center">
                        <span class="text-[10px] uppercase font-bold text-slate-600 tracking-wider">Sisa Utang Petani:</span>
                        <span id="displaySisaKewajiban" class="text-lg font-black text-rose-600">Rp 0</span>
                        <span id="displayWaPetani" class="text-[11px] text-slate-500 truncate">Pilih petani terlebih dahulu</span>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-2">Bentuk Modal *</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center space-x-3 p-3.5 rounded-2xl border border-slate-200 cursor-pointer hover:bg-slate-50 has-checked:border-[#14532d] has-checked:bg-[#f7faf7]">
                        <input type="radio" name="jenis_modal" id="jenis_modal_barang" value="barang" checked class="text-[#14532d] focus:ring-[#15803d]">
                        <div>
                            <span class="font-bold text-xs text-slate-800 block">Bahan / Barang</span>
                            <span class="text-[11px] text-slate-500">Pupuk, racun, obat, bibit sayur</span>
                        </div>
                    </label>

                    <label class="flex items-center space-x-3 p-3.5 rounded-2xl border border-slate-200 cursor-pointer hover:bg-slate-50 has-checked:border-[#14532d] has-checked:bg-[#f7faf7]">
                        <input type="radio" name="jenis_modal" id="jenis_modal_uang" value="uang" class="text-[#14532d] focus:ring-[#15803d]">
                        <div>
                            <span class="font-bold text-xs text-slate-800 block">Uang Tunai</span>
                            <span class="text-[11px] text-slate-500">Olah lahan, sewa traktor, upah kerja</span>
                        </div>
                    </label>
                </div>
                @error('jenis_modal') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="kategoriInput" class="block text-xs font-semibold text-slate-700 mb-1">Kategori Kebutuhan Budidaya *</label>
                <input type="text" name="kategori_kebutuhan" id="kategoriInput" value="{{ old('kategori_kebutuhan') }}" placeholder="Pilih kategori di bawah atau ketik sendiri" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d] focus:border-transparent">
                @error('kategori_kebutuhan') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
                <div class="flex flex-wrap gap-1.5 mt-2">
                    <button type="button" onclick="setKategori('Pupuk & Nutrisi')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-[#14532d]/10 text-[11px] text-slate-600 font-medium min-h-11 inline-flex items-center justify-center">Pupuk & Nutrisi</button>
                    <button type="button" onclick="setKategori('Obat & Pestisida')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-[#14532d]/10 text-[11px] text-slate-600 font-medium min-h-11 inline-flex items-center justify-center">Obat & Pestisida</button>
                    <button type="button" onclick="setKategori('Bibit / Benih')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-[#14532d]/10 text-[11px] text-slate-600 font-medium min-h-11 inline-flex items-center justify-center">Bibit / Benih</button>
                    <button type="button" onclick="setKategori('Pengolahan Lahan')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-[#14532d]/10 text-[11px] text-slate-600 font-medium min-h-11 inline-flex items-center justify-center">Pengolahan Lahan</button>
                    <button type="button" onclick="setKategori('Upah Tenaga Kerja')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-[#14532d]/10 text-[11px] text-slate-600 font-medium min-h-11 inline-flex items-center justify-center">Upah Tenaga Kerja</button>
                </div>
            </div>

            <div>
                <label for="rincian_barang" class="block text-xs font-semibold text-slate-700 mb-1">Rincian Barang / Keperluan</label>
                <input id="rincian_barang" type="text" name="rincian_barang" value="{{ old('rincian_barang') }}" placeholder="Contoh: Pupuk NPK Mutiara 50kg (1 sak)"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d] focus:border-transparent">
                @error('rincian_barang') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="nominalDisplay" class="block text-xs font-semibold text-slate-700 mb-1">Nominal Modal (Rp) *</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500 font-bold text-sm">
                        Rp
                    </div>
                    <input type="text" name="nominal_display" id="nominalDisplay" value="{{ old('nominal_display') }}" required placeholder="0" oninput="formatRupiah(this)" class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 text-base font-extrabold text-slate-900 focus:ring-2 focus:ring-[#15803d] focus:border-transparent" />
                    <input type="hidden" name="nominal" id="nominal" value="{{ old('nominal') }}" />
                </div>
                @error('nominal') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
                <span class="text-[11px] text-slate-600 mt-1 block">Nominal ini akan otomatis menambah total kewajiban petani kepada pengepul.</span>
            </div>

            <div>
                <label for="catatan" class="block text-xs font-semibold text-slate-700 mb-1">Catatan Tambahan</label>
                <textarea id="catatan" name="catatan" rows="2" placeholder="Catatan kesepakatan"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d] focus:border-transparent">{{ old('catatan') }}</textarea>
                @error('catatan') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- WhatsApp Notify Checkbox -->
            <div class="p-4 rounded-2xl bg-white border border-slate-200 border-l-4 border-l-[#eab308] flex items-start space-x-3">
                <input type="checkbox" name="kirim_wa" value="1" id="kirimWa" checked class="mt-1 rounded border-slate-400 text-[#14532d] focus:ring-[#15803d]">
                <label for="kirimWa" class="text-xs text-slate-700 cursor-pointer">
                    <strong class="block font-bold text-slate-900">Catat notifikasi WhatsApp</strong>
                    <span class="text-slate-500">Mode simulasi: pesan hanya masuk log dan belum terkirim ke petani.</span>
                </label>
            </div>

            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-[#eab308] hover:bg-[#facc15] text-[#1a2e22] text-xs font-extrabold shadow-md transition min-h-11 inline-flex items-center justify-center">
                    Simpan Modal Tani
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function setKategori(nama) {
        document.getElementById('kategoriInput').value = nama;
    }
</script>
<script>
function formatRupiah(elem) {
    // Hapus semua karakter selain angka
    let clean = elem.value.replace(/[^0-9]/g, '');
    if (clean === '') {
        document.getElementById('nominal').value = '';
        return;
    }
    const number = parseInt(clean, 10);
    // Set nilai numerik ke hidden input
    document.getElementById('nominal').value = number;
    // Tampilkan format rupiah
    elem.value = number.toLocaleString('id-ID');
}
</script>
<script>
function updatePetaniInfo() {
    const select = document.getElementById('petaniSelect');
    const opt = select.options[select.selectedIndex];
    if (opt && opt.value) {
        const kewajiban = parseFloat(opt.getAttribute('data-kewajiban')) || 0;
        const wa = opt.getAttribute('data-wa');
        document.getElementById('displaySisaKewajiban').innerText = 'Rp ' + kewajiban.toLocaleString('id-ID');
        document.getElementById('displayWaPetani').innerText = 'WA: ' + wa;
    } else {
        document.getElementById('displaySisaKewajiban').innerText = 'Rp 0';
        document.getElementById('displayWaPetani').innerText = 'Pilih petani terlebih dahulu';
    }
}
updatePetaniInfo();
</script>
@endsection
