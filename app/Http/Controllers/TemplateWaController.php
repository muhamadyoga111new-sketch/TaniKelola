<?php

namespace App\Http\Controllers;

use App\Models\TemplateWa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class TemplateWaController extends Controller
{
    /**
     * Daftar pilihan template bersama untuk pengepul dan admin.
     * Petani ditolak middleware role di rute.
     */
    public function index()
    {
        $templates = [];
        foreach (TemplateWa::definisi() as $kunci => $definisi) {
            $templates[$kunci] = [
                'judul' => $definisi['judul'],
                'keterangan' => $definisi['keterangan'],
                'diubah' => trim(TemplateWa::ambil($kunci)) !== trim($definisi['bawaan']),
            ];
        }

        return view('template_wa.index', compact('templates'));
    }

    /**
     * Halaman edit satu template.
     */
    public function edit(string $kunci)
    {
        abort_unless(array_key_exists($kunci, TemplateWa::definisi()), 404);

        $definisi = TemplateWa::definisi()[$kunci];
        $template = $definisi + [
            'isi' => TemplateWa::ambil($kunci),
            'pratinjau' => TemplateWa::render(TemplateWa::ambil($kunci), $definisi['contoh']),
        ];

        return view('template_wa.edit', compact('kunci', 'template'));
    }

    public function update(Request $request, string $kunci)
    {
        abort_unless(array_key_exists($kunci, TemplateWa::definisi()), 404);

        $kolom = 'template_' . $kunci;
        $validated = $request->validate([
            $kolom => ['required', 'string', 'max:3000'],
        ], [
            $kolom . '.required' => 'Isi template tidak boleh kosong.',
            $kolom . '.max' => 'Isi template paling panjang 3.000 karakter.',
        ]);

        if (!Schema::hasTable('template_wa')) {
            return back()->withInput()->with('error', 'Tabel template belum ada. Jalankan php artisan migrate terlebih dahulu.');
        }

        TemplateWa::updateOrCreate(
            ['kunci' => $kunci],
            ['isi' => trim($validated[$kolom])]
        );

        return redirect()
            ->route('template_wa.index')
            ->with('success', 'Template ' . TemplateWa::definisi()[$kunci]['judul'] . ' berhasil disimpan.');
    }

    public function reset(string $kunci)
    {
        abort_unless(array_key_exists($kunci, TemplateWa::definisi()), 404);

        if (!Schema::hasTable('template_wa')) {
            return back()->with('error', 'Tabel template belum ada. Jalankan php artisan migrate terlebih dahulu.');
        }

        TemplateWa::updateOrCreate(
            ['kunci' => $kunci],
            ['isi' => TemplateWa::bawaan($kunci)]
        );

        return redirect()
            ->route('template_wa.index')
            ->with('success', 'Template ' . TemplateWa::definisi()[$kunci]['judul'] . ' dikembalikan ke bawaan.');
    }
}
