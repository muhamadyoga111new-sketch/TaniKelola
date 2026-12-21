@extends('layouts.app')

@section('title', 'Pengaturan Template WhatsApp')
@section('page_title', 'Pengaturan Template WhatsApp')
@section('page_subtitle', 'Ubah teks pesan WhatsApp untuk petani')

@section('back_button')
    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('pengepul.wa_log.index') }}" aria-label="Kembali" title="Kembali" class="shrink-0 -ml-2 w-11 h-11 inline-flex items-center justify-center rounded-xl text-slate-800 hover:bg-slate-50 transition">
        <svg aria-hidden="true" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
@endsection

@section('content')
<div class="space-y-4 sm:space-y-6 pb-6">

    <div class="bg-white p-4 sm:p-5 rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-xs">
        <h3 class="font-bold text-sm text-slate-900">Cara mengubah template</h3>
        <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
            Tulis teks pesan seperti biasa. Penanda dalam kurung kurawal, misalnya
            <span class="font-bold text-[#14532d]">{nama_petani}</span>, akan diganti data asli saat pesan dikirim.
            Tekan tombol penanda untuk menyisipkannya ke kolom teks, lalu periksa pratinjau contoh pesannya sebelum menyimpan.
            Penanda yang salah ketik akan tampil apa adanya di pesan, jadi cocokkan dengan daftar penanda tiap template.
        </p>
    </div>

    @foreach($templates as $kunci => $template)
        <section id="template-{{ $kunci }}" class="bg-white p-4 sm:p-5 rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-xs scroll-mt-24">
            <h3 class="font-bold text-sm sm:text-base text-slate-900">{{ $template['judul'] }}</h3>
            <p class="text-xs text-slate-600 mt-0.5">{{ $template['keterangan'] }}</p>

            <form method="POST" action="{{ route('template_wa.update', $kunci) }}" class="mt-4">
                @csrf
                @method('PUT')

                <label for="template_{{ $kunci }}" class="block text-xs font-semibold text-slate-700 mb-1.5">Isi Template</label>
                <textarea id="template_{{ $kunci }}" name="template_{{ $kunci }}" rows="14" maxlength="3000"
                    data-template-teks="{{ $kunci }}"
                    class="w-full rounded-xl border border-slate-400 px-3.5 py-2.5 text-base sm:text-sm leading-relaxed text-slate-800 focus:border-[#15803d] focus:outline-none focus:ring-2 focus:ring-[#15803d]/30 @error('template_' . $kunci) border-rose-600 @enderror">{{ old('template_' . $kunci, $template['isi']) }}</textarea>
                @error('template_' . $kunci)
                    <p class="text-[11px] font-semibold text-rose-700 mt-1.5">{{ $message }}</p>
                @enderror

                <span class="block text-xs font-semibold text-slate-700 mt-4 mb-2">Penanda yang tersedia, tekan untuk menyisipkan</span>
                <div class="flex flex-wrap gap-2">
                    @foreach($template['penanda'] as $namaPenanda => $keteranganPenanda)
                        <button type="button" data-sisip-penanda="{{ $kunci }}" data-penanda="{{ '{' . $namaPenanda . '}' }}"
                            title="{{ $keteranganPenanda }}"
                            class="min-h-11 px-3 rounded-xl border border-slate-400 bg-white text-xs font-bold text-[#14532d] hover:bg-[#f7faf7] transition">
                            {{ '{' . $namaPenanda . '}' }}
                        </button>
                    @endforeach
                </div>
                <ul class="mt-2 space-y-0.5">
                    @foreach($template['penanda'] as $namaPenanda => $keteranganPenanda)
                        <li class="text-[11px] text-slate-600"><span class="font-bold text-[#14532d]">{{ '{' . $namaPenanda . '}' }}</span> = {{ $keteranganPenanda }}</li>
                    @endforeach
                </ul>

                <span class="block text-xs font-semibold text-slate-700 mt-4 mb-1.5">Pratinjau contoh pesan</span>
                <pre data-template-pratinjau="{{ $kunci }}" class="whitespace-pre-wrap break-words rounded-xl bg-[#f7faf7] border border-slate-200 px-3.5 py-3 text-xs sm:text-sm leading-relaxed text-slate-800">{{ $template['pratinjau'] }}</pre>

                <button type="submit" class="mt-4 w-full sm:w-auto min-h-11 px-5 rounded-xl bg-[#eab308] text-[#14532d] text-xs font-extrabold hover:bg-[#facc15] transition">
                    Simpan Template
                </button>
            </form>

            <form method="POST" action="{{ route('template_wa.reset', $kunci) }}" class="mt-3"
                data-konfirmasi-judul="Kembalikan template ke bawaan?"
                data-konfirmasi-pesan="Template {{ $template['judul'] }} akan diganti teks bawaan aplikasi. Perubahan yang sudah disimpan pada template ini hilang."
                data-konfirmasi-teks="Kembalikan">
                @csrf
                <button type="submit" class="w-full sm:w-auto min-h-11 px-5 rounded-xl border border-rose-300 bg-white text-xs font-bold text-rose-700 hover:bg-rose-50 transition">
                    Kembalikan ke Bawaan
                </button>
            </form>
        </section>
    @endforeach
</div>

<script>
    (function () {
        var contoh = @json(collect($templates)->map(fn ($t) => $t['contoh']));

        function pratinjau(kunci) {
            var teks = document.querySelector('[data-template-teks="' + kunci + '"]');
            var hasil = document.querySelector('[data-template-pratinjau="' + kunci + '"]');
            if (!teks || !hasil) return;
            var isi = teks.value;
            var data = contoh[kunci] || {};
            Object.keys(data).forEach(function (nama) {
                isi = isi.split('{' + nama + '}').join(data[nama]);
            });
            hasil.textContent = isi;
        }

        document.querySelectorAll('[data-template-teks]').forEach(function (teks) {
            var kunci = teks.getAttribute('data-template-teks');
            pratinjau(kunci);
            teks.addEventListener('input', function () { pratinjau(kunci); });
        });

        document.querySelectorAll('[data-sisip-penanda]').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                var kunci = tombol.getAttribute('data-sisip-penanda');
                var penanda = tombol.getAttribute('data-penanda');
                var teks = document.querySelector('[data-template-teks="' + kunci + '"]');
                if (!teks) return;
                var awal = teks.selectionStart || 0;
                var akhir = teks.selectionEnd || 0;
                teks.value = teks.value.slice(0, awal) + penanda + teks.value.slice(akhir);
                teks.focus();
                var posisi = awal + penanda.length;
                teks.setSelectionRange(posisi, posisi);
                pratinjau(kunci);
            });
        });
    })();
</script>
@endsection
