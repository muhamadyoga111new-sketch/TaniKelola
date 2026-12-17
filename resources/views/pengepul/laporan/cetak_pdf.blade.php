<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan - TaniKelola</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; margin: 0; }
        .kop { border-bottom: 2px solid #111; padding-bottom: 8px; margin-bottom: 14px; text-align: center; }
        .kop h1 { font-size: 17px; font-weight: bold; margin: 0; text-transform: uppercase; }
        .kop h2 { font-size: 12px; font-weight: bold; margin: 2px 0; text-transform: uppercase; }
        .muted { color: #555; font-size: 10px; }
        .judul { text-align: center; margin: 14px 0; }
        .judul h3 { font-size: 12px; font-weight: bold; text-transform: uppercase; text-decoration: underline; margin: 0; }
        table.data { width: 100%; border-collapse: collapse; margin: 12px 0; font-size: 10px; }
        table.data th, table.data td { border: 1px solid #bbb; padding: 5px 6px; vertical-align: top; }
        table.data thead th { background: #f0f0f0; text-transform: uppercase; text-align: center; }
        table.data tfoot td { background: #f0f0f0; font-weight: bold; border-top: 2px solid #111; }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .rose { color: #b91c1c; }
        .small { font-size: 9px; color: #555; }
        table.sign { width: 100%; margin-top: 36px; font-size: 11px; }
        table.sign td { width: 50%; text-align: center; vertical-align: top; }
        .sign-space { height: 64px; }
        .sign-name { font-weight: bold; text-decoration: underline; }
    </style>
</head>
<body>

    <div class="kop">
        <h1>SISTEM INFORMASI TANIKELOLA</h1>
        <h2>PENGELOLAAN MODAL DAN TRANSAKSI HASIL PANEN PETANI - PENGEPUL</h2>
        <span class="muted">Mitra Pengepul: Bpk. Mohtar &bull; Desa Bajuin, Kec. Bajuin, Kab. Tanah Laut, Kalimantan Selatan</span>
    </div>

    <div class="judul">
        <h3>
            @if($jenisLaporan === 'kewajiban')
                LAPORAN REKAPITULASI KEWAJIBAN &amp; SISA MODAL PETANI
            @elseif($jenisLaporan === 'transaksi')
                LAPORAN TRANSAKSI PEMBELIAN HASIL PANEN
            @else
                LAPORAN PEMBERIAN MODAL KEBUTUHAN BUDIDAYA
            @endif
        </h3>
        <span class="muted">
            @if($jenisLaporan !== 'kewajiban')
                Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y') }}
            @else
                Status Data per: {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
            @endif
            @if($selectedPetani) &bull; Petani: {{ $selectedPetani->nama_petani }} @endif
        </span>
    </div>

    @if($jenisLaporan === 'kewajiban')
        <table class="data">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Petani</th>
                    <th>No. WhatsApp</th>
                    <th>Total Modal</th>
                    <th>Potongan Panen</th>
                    <th>Bayar Tunai</th>
                    <th>Total Terbayar</th>
                    <th>Sisa Kewajiban</th>
                </tr>
            </thead>
            <tbody>
                @php $sumModal=0; $sumPot=0; $sumTun=0; $sumSisa=0; @endphp
                @foreach($dataLaporan as $i => $row)
                    @php
                        $pot = $row->transaksiPanens->sum('potongan_kewajiban');
                        $tun = $row->pembayaranKewajibans->sum('jumlah_bayar');
                        $sumModal += $row->total_modal;
                        $sumPot += $pot;
                        $sumTun += $tun;
                        $sumSisa += $row->sisa_kewajiban;
                    @endphp
                    <tr>
                        <td class="center">{{ $i + 1 }}</td>
                        <td class="bold">{{ $row->nama_petani }}</td>
                        <td class="center">{{ $row->no_wa }}</td>
                        <td class="right">Rp {{ number_format($row->total_modal, 0, ',', '.') }}</td>
                        <td class="right">Rp {{ number_format($pot, 0, ',', '.') }}</td>
                        <td class="right">Rp {{ number_format($tun, 0, ',', '.') }}</td>
                        <td class="right bold">Rp {{ number_format($pot + $tun, 0, ',', '.') }}</td>
                        <td class="right bold">Rp {{ number_format($row->sisa_kewajiban, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="center">TOTAL:</td>
                    <td class="right">Rp {{ number_format($sumModal, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($sumPot, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($sumTun, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($sumPot + $sumTun, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($sumSisa, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    @elseif($jenisLaporan === 'transaksi')
        <table class="data">
            <thead>
                <tr>
                    <th>No. TRX &amp; Tanggal</th>
                    <th>Nama Petani</th>
                    <th>Rincian Sayur &amp; Timbangan</th>
                    <th>Nilai Bruto</th>
                    <th>Potongan Utang</th>
                    <th>Uang Diterima Petani</th>
                </tr>
            </thead>
            <tbody>
                @php $sumB=0; $sumP=0; $sumNet=0; @endphp
                @foreach($dataLaporan as $trx)
                    @php $sumB += $trx->total_bruto; $sumP += $trx->potongan_kewajiban; $sumNet += $trx->uang_diterima_petani; @endphp
                    <tr>
                        <td>
                            {{ $trx->nomor_transaksi }}<br>
                            <span class="small">{{ \Carbon\Carbon::parse($trx->tanggal_transaksi)->format('d/m/Y') }}</span>
                        </td>
                        <td class="bold">{{ $trx->petani->nama_petani }}</td>
                        <td>
                            @foreach($trx->details as $d)
                                <div>&bull; {{ $d->komoditas->nama_komoditas }}: {{ rtrim(rtrim(number_format($d->jumlah_panen, 3, ',', '.'), '0'), ',') }} {{ $d->komoditas->satuan }} × Rp {{ number_format($d->harga_beli, 0, ',', '.') }}</div>
                            @endforeach
                        </td>
                        <td class="right">Rp {{ number_format($trx->total_bruto, 0, ',', '.') }}</td>
                        <td class="right rose">-Rp {{ number_format($trx->potongan_kewajiban, 0, ',', '.') }}</td>
                        <td class="right bold">Rp {{ number_format($trx->uang_diterima_petani, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="center">TOTAL:</td>
                    <td class="right">Rp {{ number_format($sumB, 0, ',', '.') }}</td>
                    <td class="right">-Rp {{ number_format($sumP, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($sumNet, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    @else
        <table class="data">
            <thead>
                <tr>
                    <th>No. Bukti &amp; Tanggal</th>
                    <th>Nama Petani</th>
                    <th>Bentuk Modal</th>
                    <th>Rincian Kebutuhan</th>
                    <th>Nominal Modal</th>
                </tr>
            </thead>
            <tbody>
                @php $sumM=0; @endphp
                @foreach($dataLaporan as $m)
                    @php $sumM += $m->nominal; @endphp
                    <tr>
                        <td>
                            {{ $m->kode_modal }}<br>
                            <span class="small">{{ \Carbon\Carbon::parse($m->tanggal_pemberian)->format('d/m/Y') }}</span>
                        </td>
                        <td class="bold">{{ $m->petani->nama_petani }}</td>
                        <td class="center">{{ ucfirst($m->jenis_modal) }}</td>
                        <td>
                            <strong>{{ $m->kategori_kebutuhan }}</strong><br>
                            <span class="small">{{ $m->rincian_barang ?? '-' }}</span>
                        </td>
                        <td class="right bold">Rp {{ number_format($m->nominal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="center">TOTAL:</td>
                    <td class="right">Rp {{ number_format($sumM, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    @endif

    <table class="sign">
        <tr>
            <td>
                <span class="muted">Mengetahui,</span>
                <div class="sign-space"></div>
                <span class="sign-name">Muhammad Yoga</span><br>
                <span class="small">NIM: 2401301003 (Peneliti)</span>
            </td>
            <td>
                <span class="muted">Bajuin, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>Pengepul Mitra,</span>
                <div class="sign-space"></div>
                <span class="sign-name">Bapak Mohtar</span><br>
                <span class="small">Pengepul Hasil Tani Bajuin</span>
            </td>
        </tr>
    </table>

</body>
</html>
