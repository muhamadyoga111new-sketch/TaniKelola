<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class TemplateWa extends Model
{
    protected $table = 'template_wa';

    protected $fillable = [
        'kunci',
        'isi',
    ];

    /**
     * Definisi tiga template: judul, keterangan, penanda yang tersedia,
     * data contoh untuk pratinjau, dan teks bawaan (persis teks kode lama).
     */
    public static function definisi(): array
    {
        return [
            'panen' => [
                'judul' => 'Nota Transaksi Panen',
                'keterangan' => 'Dikirim ke petani setelah panen dicatat pengepul.',
                'penanda' => [
                    'nama_petani' => 'Nama petani',
                    'nomor_transaksi' => 'Nomor transaksi panen',
                    'tanggal' => 'Tanggal transaksi',
                    'rincian_komoditas' => 'Baris rincian komoditas (jumlah × harga = subtotal)',
                    'total_nilai' => 'Total nilai panen',
                    'potongan_kewajiban' => 'Potongan modal/utang',
                    'uang_diterima' => 'Uang diterima petani',
                    'sisa_kewajiban' => 'Sisa kewajiban sesudah transaksi',
                ],
                'contoh' => [
                    'nama_petani' => 'Pak Sugeng',
                    'nomor_transaksi' => 'TRX-202612-0001',
                    'tanggal' => '21 Desember 2026',
                    'rincian_komoditas' => "  1. Tomat: 50 kg × Rp 11.000 = Rp 550.000\n  2. Cabai Rawit: 10,5 kg × Rp 38.000 = Rp 399.000\n",
                    'total_nilai' => 'Rp 949.000',
                    'potongan_kewajiban' => 'Rp 400.000',
                    'uang_diterima' => 'Rp 549.000',
                    'sisa_kewajiban' => 'Rp 125.000',
                ],
                'bawaan' => <<<'TEKS'
*NOTA TRANSAKSI HASIL PANEN*
*TaniKelola - Pengepul Bpk. Mohtar*
-------------------------------------------
No. Transaksi : {nomor_transaksi}
Tanggal       : {tanggal}
Nama Petani   : {nama_petani}

*Rincian Panen:*
{rincian_komoditas}
-------------------------------------------
Total Nilai Panen   : *{total_nilai}*
Potongan Modal/Utang: -{potongan_kewajiban}
-------------------------------------------
💰 *UANG DITERIMA*  : *{uang_diterima}*
-------------------------------------------
📌 *Sisa Kewajiban* : *{sisa_kewajiban}*

Terima kasih atas kerja samanya. Bukti ini sah diterbitkan otomatis melalui Sistem Informasi TaniKelola.
TEKS,
            ],
            'modal' => [
                'judul' => 'Bukti Pemberian Modal',
                'keterangan' => 'Dikirim ke petani setelah modal diberikan pengepul.',
                'penanda' => [
                    'nama_petani' => 'Nama petani',
                    'nomor_bukti' => 'Nomor bukti modal',
                    'tanggal' => 'Tanggal pemberian modal',
                    'jenis_modal' => 'Jenis modal (Barang/Uang)',
                    'kategori_kebutuhan' => 'Kategori kebutuhan',
                    'baris_rincian' => 'Baris rincian barang, kosong bila tidak ada rincian',
                    'nominal_modal' => 'Nominal modal',
                    'sisa_kewajiban' => 'Total sisa kewajiban petani',
                ],
                'contoh' => [
                    'nama_petani' => 'Pak Sugeng',
                    'nomor_bukti' => 'MDL-202612-0001',
                    'tanggal' => '21 Desember 2026',
                    'jenis_modal' => 'Barang',
                    'kategori_kebutuhan' => 'Pupuk & Nutrisi',
                    'baris_rincian' => "Rincian      : Pupuk NPK 2 karung\n",
                    'nominal_modal' => 'Rp 300.000',
                    'sisa_kewajiban' => 'Rp 425.000',
                ],
                'bawaan' => <<<'TEKS'
*BUKTI PEMBERIAN MODAL TANI*
*TaniKelola - Pengepul Bpk. Mohtar*
-------------------------------------------
No. Bukti    : {nomor_bukti}
Tanggal      : {tanggal}
Nama Petani  : {nama_petani}
Jenis Modal  : {jenis_modal} ({kategori_kebutuhan})
{baris_rincian}Nominal Modal: *{nominal_modal}*
-------------------------------------------
📌 *Total Sisa Kewajiban*: *{sisa_kewajiban}*

Catatan ini telah tercatat dalam buku kewajiban Sistem TaniKelola.
TEKS,
            ],
            'pembayaran' => [
                'judul' => 'Bukti Pembayaran Kewajiban',
                'keterangan' => 'Dikirim ke petani setelah pembayaran tunai dicatat pengepul.',
                'penanda' => [
                    'nama_petani' => 'Nama petani',
                    'nomor_kwitansi' => 'Nomor kwitansi pembayaran',
                    'tanggal' => 'Tanggal pembayaran',
                    'jumlah_bayar' => 'Jumlah yang dibayar',
                    'metode_bayar' => 'Metode pembayaran',
                    'sisa_kewajiban' => 'Sisa kewajiban baru sesudah pembayaran',
                ],
                'contoh' => [
                    'nama_petani' => 'Pak Sugeng',
                    'nomor_kwitansi' => 'BYR-202612-0001',
                    'tanggal' => '21 Desember 2026',
                    'jumlah_bayar' => 'Rp 150.000',
                    'metode_bayar' => 'Tunai / Cash',
                    'sisa_kewajiban' => 'Rp 125.000',
                ],
                'bawaan' => <<<'TEKS'
*BUKTI PEMBAYARAN KEWAJIBAN*
*TaniKelola - Pengepul Bpk. Mohtar*
-------------------------------------------
No. Kwitansi : {nomor_kwitansi}
Tanggal      : {tanggal}
Nama Petani  : {nama_petani}
Jumlah Bayar : *{jumlah_bayar}*
Metode       : {metode_bayar}
-------------------------------------------
📌 *Sisa Kewajiban Baru*: *{sisa_kewajiban}*

Pembayaran tunai Anda telah berhasil diverifikasi dan dicatat.
TEKS,
            ],
        ];
    }

    public static function bawaan(string $kunci): string
    {
        return self::definisi()[$kunci]['bawaan'] ?? '';
    }

    /**
     * Isi template yang berlaku: dari database bila ada, selain itu bawaan
     * kode. Tabel yang belum dimigrasi tidak membuat aplikasi error.
     */
    public static function ambil(string $kunci): string
    {
        try {
            if (Schema::hasTable('template_wa')) {
                $isi = self::where('kunci', $kunci)->value('isi');
                if (is_string($isi) && trim($isi) !== '') {
                    return $isi;
                }
            }
        } catch (\Throwable $e) {
            // Jatuh ke template bawaan di bawah.
        }

        return self::bawaan($kunci);
    }

    /**
     * Ganti penanda {nama} dengan data. Penanda yang tidak dikenal
     * dibiarkan apa adanya supaya terlihat dan bisa diperbaiki.
     */
    public static function render(string $isi, array $data): string
    {
        $pengganti = [];
        foreach ($data as $nama => $nilai) {
            $pengganti['{' . $nama . '}'] = (string) $nilai;
        }

        return strtr($isi, $pengganti);
    }

    public static function renderDariDatabase(string $kunci, array $data): string
    {
        return self::render(self::ambil($kunci), $data);
    }
}
