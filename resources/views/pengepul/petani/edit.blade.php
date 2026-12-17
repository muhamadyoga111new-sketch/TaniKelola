@extends('layouts.app')

@section('title', 'Edit Petani - ' . $petani->nama_petani)
@section('page_title', 'Perbarui Data Petani')
@section('page_subtitle', 'Edit informasi profil dan akun petani ' . $petani->nama_petani)

@section('back_button')
    <a href="{{ route('pengepul.petani.index') }}" aria-label="Kembali" title="Kembali" class="shrink-0 -ml-2 w-11 h-11 inline-flex items-center justify-center rounded-xl text-slate-800 hover:bg-slate-50 transition">
        <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
@endsection

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6 sm:p-8">
        <form id="petaniForm" action="{{ route('pengepul.petani.update', $petani) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="border-b border-slate-100 pb-4">
                <h3 class="font-bold text-base text-slate-900">Data Profil Petani</h3>
                <p class="text-xs text-slate-500">Kelola informasi mitra tani Desa Bajuin.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nama_petani" class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap Petani *</label>
                    <input id="nama_petani" type="text" name="nama_petani" value="{{ old('nama_petani', $petani->nama_petani) }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d]">
                    @error('nama_petani') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="no_wa" class="block text-xs font-semibold text-slate-700 mb-1">Nomor WhatsApp Aktif *</label>
                    <input id="no_wa" type="text" name="no_wa" value="{{ old('no_wa', $petani->no_wa) }}" required inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d]">
                    @error('no_wa') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="nik" class="block text-xs font-semibold text-slate-700 mb-1">NIK</label>
                    <input id="nik" type="text" name="nik" value="{{ old('nik', $petani->nik) }}" inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d]">
                    @error('nik') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="status" class="block text-xs font-semibold text-slate-700 mb-1">Status Kemitraan *</label>
                    <select data-dropdown-custom id="status" name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d]">
                        <option value="aktif" {{ $petani->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ $petani->status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="luas_lahan" class="block text-xs font-semibold text-slate-700 mb-1">Estimasi Luas Lahan</label>
                    <input id="luas_lahan" type="text" name="luas_lahan" value="{{ old('luas_lahan', $petani->luas_lahan) }}" inputmode="decimal" oninput="this.value=bersihkanDesimal(this.value)"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d]">
                    @error('luas_lahan') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="komoditas_utama" class="block text-xs font-semibold text-slate-700 mb-1">Komoditas Utama Sayuran</label>
                    <input id="komoditas_utama" type="text" name="komoditas_utama" value="{{ old('komoditas_utama', $petani->komoditas_utama) }}"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d]">
                    @error('komoditas_utama') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1">Alamat Lengkap Kebun</label>
                <textarea id="alamat" name="alamat" rows="2"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d]">{{ old('alamat', $petani->alamat) }}</textarea>
                @error('alamat') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="border-b border-slate-100 pb-4 pt-2">
                <h3 class="font-bold text-base text-slate-900">Perbarui Kata Sandi Akun (Opsional)</h3>
                <p class="text-xs text-slate-500">Username: <strong>{{ $petani->user->username ?? '-' }}</strong>. Kosongkan sandi jika tidak ingin diubah.</p>
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi Baru</label>
                <div class="relative">
                    <input type="password" name="password" id="password" placeholder="••••••••"
                        class="w-full pr-12 px-3.5 py-2.5 rounded-xl border border-slate-200 text-base sm:text-sm focus:ring-2 focus:ring-[#15803d]">
<button type="button" class="toggle-password absolute inset-y-0 right-0 w-11 flex items-center justify-center text-slate-500 hover:text-[#14532d]" data-target="password" title="Tampilkan / Sembunyikan Kata Sandi" aria-label="Tampilkan / Sembunyikan Kata Sandi">
                        <svg aria-hidden="true" class="eye-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        <svg aria-hidden="true" class="eye-off-icon w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                    </button>
                </div>
                @error('password') <p class="text-rose-700 text-[11px] mt-1">{{ $message }}</p> @enderror
                <span class="text-[11px] text-slate-600 mt-1 block">Kosongkan jika tidak ingin mengganti. Kata sandi baru minimal 8 karakter, ada huruf besar, kecil, dan angka.</span>
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                <button type="button" data-konfirmasi-target="deleteForm" data-konfirmasi-judul="Hapus petani?" data-konfirmasi-pesan="Petani {{ $petani->nama_petani }} akan dihapus. Data yang sudah dihapus tidak bisa dikembalikan." class="px-4 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition min-h-11 inline-flex items-center justify-center">
                    Hapus Petani
                </button>
                <div class="flex space-x-2">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#eab308] hover:bg-[#facc15] text-[#1a2e22] text-xs font-extrabold shadow-md transition min-h-11 inline-flex items-center justify-center">
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </form>

        <form id="deleteForm" action="{{ route('pengepul.petani.destroy', $petani) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Luas lahan: hanya angka dan satu tanda desimal (titik atau koma).
    function bersihkanDesimal(v) {
        let s = String(v ?? '').replace(/[^0-9.,]/g, '');
        const i = s.search(/[.,]/);
        if (i !== -1) s = s.slice(0, i + 1) + s.slice(i + 1).replace(/[.,]/g, '');
        return s;
    }
    // Simpan dengan titik sebagai desimal, supaya "0,5" tidak tersimpan sebagai "0,5".
    const formPetani = document.getElementById('petaniForm');
    if (formPetani) formPetani.addEventListener('submit', function () {
        const luas = formPetani.querySelector('input[name="luas_lahan"]');
        if (luas) luas.value = luas.value.replace(',', '.');
    });

    // Tampilkan / sembunyikan kata sandi (tombol mata).
    document.querySelectorAll('.toggle-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.getAttribute('data-target'));
            if (!input) return;
            var show = input.getAttribute('type') === 'password';
            input.setAttribute('type', show ? 'text' : 'password');
            btn.querySelector('.eye-icon').classList.toggle('hidden', show);
            btn.querySelector('.eye-off-icon').classList.toggle('hidden', !show);
        });
    });
</script>
@endpush
