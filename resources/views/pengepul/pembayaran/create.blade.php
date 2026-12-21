@extends('layouts.app')

@section('title', 'Catat Pembayaran Tunai')
@section('page_title', 'Catat Pembayaran Tunai Kewajiban')
@section('page_subtitle', 'Pencatatan uang tunai langsung dari petani untuk mencicil atau melunasi sisa kewajiban modal')

@php
    // Kembali ke halaman asal: detail petani, beranda, atau halaman pengepul
    // tempat tombol + Catat ditekan. Parameter 'dari' hanya diterima bila
    // berupa path internal pengepul, bukan URL bebas.
    $dari = request('dari');
    $backUrl = $selectedPetaniId
        ? route('pengepul.petani.show', $selectedPetaniId)
        : ($dari === 'beranda'
            ? route('pengepul.dashboard')
            : (is_string($dari) && $dari !== request()->path() && preg_match('#^pengepul/[a-z0-9\-/]*$#', $dari) ? url('/' . $dari) : route('pengepul.pembayaran.index')));
@endphp

@section('back_button')
    <a href="{{ $backUrl }}" aria-label="Kembali" title="Kembali" class="shrink-0 -ml-2 w-11 h-11 inline-flex items-center justify-center rounded-xl text-slate-800 hover:bg-slate-50 transition">
        <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
        <form action="{{ route('pengepul.pembayaran.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="kode_pembayaran" class="block text-xs font-semibold text-slate-700 mb-1">Nomor Kwitansi Pembayaran *</label>
                    <input id="kode_pembayaran" type="text" name="kode_pembayaran" value="{{ old('kode_pembayaran', $kodeOtomatis) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d] bg-slate-50 font-mono font-bold">
                    @error('kode_pembayaran') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tanggal_bayar" class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Pembayaran *</label>
                    <input id="tanggal_bayar" type="date" name="tanggal_bayar" value="{{ old('tanggal_bayar', date('Y-m-d')) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d]">
                    @error('tanggal_bayar') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="petaniSelect" class="block text-xs font-semibold text-slate-700 mb-1">Pilih Petani Pembayar *</label>
                <select data-dropdown-custom name="petani_id" id="petaniSelect" required onchange="updateDebtInfo()" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d]">
                    <option value="">Pilih Petani yang Memiliki Kewajiban</option>
                    @foreach($petanis as $p)
                        <option value="{{ $p->id }}" data-debt="{{ $p->sisa_kewajiban }}" {{ (old('petani_id', $selectedPetaniId) == $p->id) ? 'selected' : '' }}>
                            {{ $p->nama_petani }}
                        </option>
                    @endforeach
                </select>
                @error('petani_id') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
                <div class="mt-2 p-3 rounded-xl bg-[#f7faf7] border border-slate-200 flex items-center justify-between text-xs">
                    <span class="text-slate-600 font-medium">Sisa Utang Petani Saat Ini:</span>
                    <span id="displayDebt" class="font-extrabold text-rose-600 text-sm">Rp 0</span>
                </div>
            </div>

            <div>
                <label for="bayarDisplay" class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Uang Pembayaran (Rp) *</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500 font-bold text-sm">Rp</span>
                    <input type="text" name="jumlah_bayar_display" id="bayarDisplay" value="{{ old('jumlah_bayar_display') }}" required placeholder="0" oninput="formatRupiahBayar(this)" class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 text-base font-extrabold text-slate-900 focus:ring-2 focus:ring-[#15803d]" />
                    <input type="hidden" name="jumlah_bayar" id="bayarInput" value="{{ old('jumlah_bayar') }}" />
                </div>
                @error('jumlah_bayar') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
                <div class="flex justify-between items-center text-[11px] text-slate-500 mt-1">
                    <span>Estimasi sisa kewajiban setelah bayar:</span>
                    <strong id="displayNewDebt" class="text-rose-600 font-bold">Rp 0</strong>
                </div>
            </div>

            <div>
                <label for="metode_bayar" class="block text-xs font-semibold text-slate-700 mb-1">Metode Pembayaran *</label>
                <input id="metode_bayar" type="text" name="metode_bayar" value="{{ old('metode_bayar', 'Tunai / Cash Langsung') }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d]">
                @error('metode_bayar') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="catatan" class="block text-xs font-semibold text-slate-700 mb-1">Catatan Tambahan</label>
                <textarea id="catatan" name="catatan" rows="2" placeholder="Contoh: Pembayaran dititipkan di rumah pengepul"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d]">{{ old('catatan') }}</textarea>
                @error('catatan') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- WhatsApp Notify -->
            <div class="p-4 rounded-2xl bg-white border border-slate-200 border-l-4 border-l-[#eab308] flex items-start space-x-3">
                <input type="checkbox" name="kirim_wa" value="1" id="kirimWa" checked class="mt-1 rounded text-[#14532d] focus:ring-[#15803d]">
                <label for="kirimWa" class="text-xs text-slate-700 cursor-pointer">
                    <strong class="block font-bold text-slate-900">Catat notifikasi WhatsApp</strong>
                    <span class="text-slate-500">Mode simulasi: pesan hanya masuk log dan belum terkirim ke petani.</span>
                </label>
            </div>

            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-[#eab308] hover:bg-[#facc15] text-[#1a2e22] text-xs font-extrabold shadow-md transition min-h-11 inline-flex items-center justify-center">
                    Simpan Pembayaran Tunai
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentDebt = 0;
    function updateDebtInfo() {
        const select = document.getElementById('petaniSelect');
        const opt = select.options[select.selectedIndex];
        if (opt && opt.value) {
            currentDebt = parseFloat(opt.getAttribute('data-debt')) || 0;
            document.getElementById('displayDebt').innerText = 'Rp ' + currentDebt.toLocaleString('id-ID');
        } else {
            currentDebt = 0;
            document.getElementById('displayDebt').innerText = 'Rp 0';
        }
        calcRemaining();
    }

    function calcRemaining() {
        const bayar = parseFloat(document.getElementById('bayarInput').value) || 0;
        const newDebt = Math.max(0, currentDebt - bayar);
        document.getElementById('displayNewDebt').innerText = 'Rp ' + newDebt.toLocaleString('id-ID');
    }

    window.addEventListener('DOMContentLoaded', updateDebtInfo);
</script>
<script>
function formatRupiahBayar(elem) {
    let clean = elem.value.replace(/[^0-9]/g, '');
    if (clean === '') {
        document.getElementById('bayarInput').value = '';
        return;
    }
    const number = parseInt(clean, 10);
    document.getElementById('bayarInput').value = number;
    elem.value = number.toLocaleString('id-ID');
    calcRemaining();
}
</script>
@endsection
