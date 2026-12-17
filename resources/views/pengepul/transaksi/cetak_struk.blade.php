<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Transaksi - {{ $transaksi->nomor_transaksi }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 0; background: #f1f5f9; font-family: 'Courier New', Courier, monospace; color: #111; }
        .struk { width: 80mm; margin: 0 auto; background: #fff; padding: 2mm 3mm 4mm; font-size: 12px; line-height: 1.45; }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .big { font-size: 15px; }
        .small { font-size: 11px; }
        .dash { border-top: 1px dashed #111; margin: 6px 0; }
        .row { display: flex; justify-content: space-between; }
        .sign { display: flex; justify-content: space-between; margin-top: 14px; text-align: center; }
        .sign div { width: 48%; }
        .sign .blank { height: 28px; }
        .hint { max-width: 560px; margin: 16px auto; background: #fff; border: 1px solid #cbd5e1; border-left: 4px solid #eab308; border-radius: 10px; padding: 14px 16px; font-family: Arial, sans-serif; font-size: 13px; line-height: 1.6; color: #334155; }
        .hint b { color: #0f172a; }
        .hint .actions { margin-top: 10px; display: flex; gap: 8px; }
        .hint button, .hint a.btn-grey { padding: 8px 14px; border-radius: 8px; font-weight: bold; font-size: 13px; cursor: pointer; border: none; text-decoration: none; display: inline-flex; align-items: center; min-height: 44px; box-sizing: border-box; }
        .hint .btn-green { background: #14532d; color: #fff; }
        .hint .btn-grey { background: #e2e8f0; color: #334155; }
        @media print {
            body { background: #fff; }
            .no-print { display: none !important; }
            @page { size: 80mm auto; margin: 0; }
            .struk { margin: 0; }
        }
    </style>
</head>
<body>

    <div class="no-print hint">
        <b>Cara mencetak struk:</b> di dialog print, pilih <b>printer thermal</b>, ukuran kertas <b>80mm</b> (atau Receipt),
        margin <b>None</b>, dan matikan <b>Header &amp; footer</b> supaya struk tidak terpotong dan tidak ada tulisan tanggal/URL browser di atas-bawah struk.
        Kalau belum ada printer thermal, pilih <b>Save as PDF</b> dulu untuk melihat hasil struknya.
        <div class="actions">
            <button type="button" class="btn-green" onclick="window.print()">Cetak Struk</button>
            <a class="btn-grey" href="{{ route('pengepul.transaksi.show', $transaksi) }}">&larr; Kembali</a>
        </div>
    </div>

    <div class="struk">
        <div class="center">
            <div class="bold big">TANIKELOLA</div>
            <div>PENGEPUL HASIL TANI &amp; SAYURAN</div>
            <div>DESA BAJUIN</div>
            <div class="small">Jl. Atilam, Desa Bajuin, Kab. Tanah Laut</div>
            <div class="small">Pimpinan: Bpk. Mohtar</div>
        </div>

        <div class="dash"></div>

        <div class="row"><span>No. Transaksi</span><span class="bold">{{ $transaksi->nomor_transaksi }}</span></div>
        <div class="row"><span>Tanggal</span><span>{{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->translatedFormat('d F Y') }}</span></div>
        <div class="row"><span>Petani</span><span class="bold">{{ $transaksi->petani->nama_petani }}</span></div>
        <div class="row"><span>WA</span><span>{{ $transaksi->petani->no_wa }}</span></div>

        <div class="dash"></div>

        @foreach($transaksi->details as $d)
            <div class="bold">{{ $d->komoditas->nama_komoditas }}</div>
            <div class="row">
                <span>{{ rtrim(rtrim(number_format($d->jumlah_panen, 3, ',', '.'), '0'), ',') }} {{ $d->komoditas->satuan }} x Rp {{ number_format($d->harga_beli, 0, ',', '.') }}</span>
                <span class="bold">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</span>
            </div>
        @endforeach

        <div class="dash"></div>

        <div class="row"><span>Total Bruto</span><span class="bold">Rp {{ number_format($transaksi->total_bruto, 0, ',', '.') }}</span></div>
        <div class="row"><span>Potongan Kewajiban</span><span>-Rp {{ number_format($transaksi->potongan_kewajiban, 0, ',', '.') }}</span></div>
        <div class="row big bold"><span>DITERIMA</span><span>Rp {{ number_format($transaksi->uang_diterima_petani, 0, ',', '.') }}</span></div>
        <div class="row small"><span>Sisa Kewajiban</span><span>Rp {{ number_format($transaksi->sisa_kewajiban_sesudah, 0, ',', '.') }}</span></div>

        <div class="dash"></div>

        <div class="center">Terima kasih</div>
        <div class="center small">Dicetak: {{ date('d/m/Y H:i') }} &bull; TaniKelola</div>

        <div class="sign">
            <div>
                Petani
                <div class="blank"></div>
                <div class="bold">{{ $transaksi->petani->nama_petani }}</div>
            </div>
            <div>
                Pengepul
                <div class="blank"></div>
                <div class="bold">Bapak Mohtar</div>
            </div>
        </div>
    </div>

    @if(request()->query('autoprint'))
    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
    @endif

</body>
</html>
