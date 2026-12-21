<?php

namespace App\Services;

use App\Models\Petani;
use App\Models\TransaksiPanen;
use App\Models\Modal;
use App\Models\PembayaranKewajiban;
use App\Models\TemplateWa;
use App\Models\WaLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    protected ?string $token;
    protected string $url;

    public function __construct()
    {
        $this->token = env('FONNTE_TOKEN');
        $this->url = env('FONNTE_URL', 'https://api.fonnte.com/send_message');
    }

    /**
     * Format nomor HP agar standar Indonesia (62xxx)
     */
    public function formatPhoneNumber(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }
        return $phone;
    }

    /**
     * Format Rupiah helper
     */
    public function rupiah($number): string
    {
        return 'Rp ' . number_format($number, 0, ',', '.');
    }

    /**
     * Kirim Pesan via Fonnte API
     */
    public function sendMessage(string $targetPhone, string $recipientName, string $message, string $notificationType = 'umum', ?int $petaniId = null): array
    {
        $target = $this->formatPhoneNumber($targetPhone);

        // Jika token kosong atau placeholder, gunakan mode simulasi yang aman & transparan
        if (empty($this->token) || in_array(strtolower($this->token), ['dummy', 'mock', 'token_fonnte_anda'])) {
            $log = WaLog::create([
                'petani_id' => $petaniId,
                'tujuan_nomor' => $target,
                'penerima_nama' => $recipientName,
                'tipe_notifikasi' => $notificationType,
                'pesan' => $message,
                'status' => 'simulasi',
                'response_api' => json_encode(['info' => 'Terkirim dalam mode simulasi (masukkan FONNTE_TOKEN di .env untuk pengiriman WA asli)']),
            ]);

            return [
                'status' => true,
                'mode' => 'simulasi',
                'message' => 'Notifikasi tercatat dalam mode simulasi (Token Fonnte belum diisi).',
                'log_id' => $log->id,
            ];
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $this->token,
            ])->timeout(10)->post($this->url, [
                'target' => $target,
                'message' => $message,
                'countryCode' => '62',
            ]);

            $result = $response->json();
            $status = ($response->successful() && isset($result['status']) && $result['status'] == true) ? 'sukses' : 'gagal';

            $log = WaLog::create([
                'petani_id' => $petaniId,
                'tujuan_nomor' => $target,
                'penerima_nama' => $recipientName,
                'tipe_notifikasi' => $notificationType,
                'pesan' => $message,
                'status' => $status,
                'response_api' => json_encode($result),
            ]);

            return [
                'status' => $status === 'sukses',
                'mode' => 'live',
                'message' => $status === 'sukses' ? 'WhatsApp berhasil terkirim.' : 'Gagal mengirim pesan WhatsApp.',
                'response' => $result,
                'log_id' => $log->id,
            ];
        } catch (\Exception $e) {
            Log::error('Fonnte WhatsApp Error: ' . $e->getMessage());

            WaLog::create([
                'petani_id' => $petaniId,
                'tujuan_nomor' => $target,
                'penerima_nama' => $recipientName,
                'tipe_notifikasi' => $notificationType,
                'pesan' => $message,
                'status' => 'gagal',
                'response_api' => json_encode(['error' => $e->getMessage()]),
            ]);

            return [
                'status' => false,
                'mode' => 'live',
                'message' => 'Koneksi ke gateway WhatsApp terganggu: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Kirim notifikasi transaksi panen sesuai spesifikasi proposal
     */
    public function sendTransaksiPanenNotification(TransaksiPanen $transaksi): array
    {
        $petani = $transaksi->petani;
        $tanggal = \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->translatedFormat('d F Y');

        $rincianItem = "";
        $no = 1;
        foreach ($transaksi->details as $item) {
            $subtotal = $this->rupiah($item->subtotal);
            $harga = $this->rupiah($item->harga_beli);
            $jumlah = rtrim(rtrim(number_format($item->jumlah_panen, 3, ',', '.'), '0'), ',');
            $rincianItem .= "  {$no}. {$item->komoditas->nama_komoditas}: {$jumlah} {$item->komoditas->satuan} × {$harga} = {$subtotal}\n";
            $no++;
        }

        $pesan = TemplateWa::renderDariDatabase('panen', [
            'nama_petani' => $petani->nama_petani,
            'nomor_transaksi' => $transaksi->nomor_transaksi,
            'tanggal' => $tanggal,
            'rincian_komoditas' => $rincianItem,
            'total_nilai' => $this->rupiah($transaksi->total_bruto),
            'potongan_kewajiban' => $this->rupiah($transaksi->potongan_kewajiban),
            'uang_diterima' => $this->rupiah($transaksi->uang_diterima_petani),
            'sisa_kewajiban' => $this->rupiah($transaksi->sisa_kewajiban_sesudah),
        ]);

        $result = $this->sendMessage($petani->no_wa, $petani->nama_petani, $pesan, 'transaksi_panen', $petani->id);

        $statusWa = $result['mode'] === 'simulasi' ? 'simulasi' : ($result['status'] ? 'terkirim' : 'gagal');
        $transaksi->update(['status_wa' => $statusWa]);

        return $result;
    }

    /**
     * Kirim notifikasi pemberian modal
     */
    public function sendModalNotification(Modal $modal): array
    {
        $petani = $modal->petani;
        $tanggal = \Carbon\Carbon::parse($modal->tanggal_pemberian)->translatedFormat('d F Y');
        $pesan = TemplateWa::renderDariDatabase('modal', [
            'nama_petani' => $petani->nama_petani,
            'nomor_bukti' => $modal->kode_modal,
            'tanggal' => $tanggal,
            'jenis_modal' => ucfirst($modal->jenis_modal),
            'kategori_kebutuhan' => $modal->kategori_kebutuhan,
            'baris_rincian' => $modal->rincian_barang ? "Rincian      : {$modal->rincian_barang}\n" : '',
            'nominal_modal' => $this->rupiah($modal->nominal),
            'sisa_kewajiban' => $this->rupiah($petani->sisa_kewajiban),
        ]);

        return $this->sendMessage($petani->no_wa, $petani->nama_petani, $pesan, 'pemberian_modal', $petani->id);
    }

    /**
     * Kirim notifikasi pembayaran tunai langsung
     */
    public function sendPembayaranTunaiNotification(PembayaranKewajiban $bayar): array
    {
        $petani = $bayar->petani;
        $tanggal = \Carbon\Carbon::parse($bayar->tanggal_bayar)->translatedFormat('d F Y');
        $pesan = TemplateWa::renderDariDatabase('pembayaran', [
            'nama_petani' => $petani->nama_petani,
            'nomor_kwitansi' => $bayar->kode_pembayaran,
            'tanggal' => $tanggal,
            'jumlah_bayar' => $this->rupiah($bayar->jumlah_bayar),
            'metode_bayar' => $bayar->metode_bayar,
            'sisa_kewajiban' => $this->rupiah($bayar->sisa_kewajiban_sesudah),
        ]);

        $result = $this->sendMessage($petani->no_wa, $petani->nama_petani, $pesan, 'pembayaran_tunai', $petani->id);

        $statusWa = $result['mode'] === 'simulasi' ? 'simulasi' : ($result['status'] ? 'terkirim' : 'gagal');
        $bayar->update(['status_wa' => $statusWa]);

        return $result;
    }
}
