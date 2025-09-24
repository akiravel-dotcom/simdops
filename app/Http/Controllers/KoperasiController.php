<?php

namespace App\Http\Controllers;

use App\Models\Koperasi;
use Illuminate\Http\Request;

class KoperasiController extends Controller
{
    public function index()
    {
        $semuaKoperasi = Koperasi::latest()->paginate(10);
        return view('koperasi.index', ['koperasis' => $semuaKoperasi]);
    }

    public function create()
    {
        return view('koperasi.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_koperasi' => 'required|string|max:255',
            'no_badan_hukum' => 'nullable|string|max:255',
            'tahun_berdiri' => 'nullable|numeric|digits:4',
            'jenis_koperasi' => 'nullable|array',
            'status' => 'nullable|string',
            'alamat' => 'nullable|string',
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',
            'kontak' => 'nullable|string',
            'anggota_l' => 'nullable|integer',
            'anggota_p' => 'nullable|integer',
            'total_anggota' => 'nullable|integer',
            'pertumbuhan_anggota' => 'nullable|string',
            'struktur_kepengurusan' => 'nullable|string',
            'usaha_utama' => 'nullable|string',
            'usaha_tambahan' => 'nullable|string',
            'modal_sendiri' => 'nullable|string',
            'modal_pinjaman' => 'nullable|string',
            'aset' => 'nullable|string',
            'simpanan_wajib' => 'nullable|string',
            'pinjaman_anggota' => 'nullable|string',
            'shu_terakhir' => 'nullable|string',
            'rat' => 'nullable|string',
            'pelatihan_anggota' => 'nullable|string',
            'kerjasama' => 'nullable|string',
            'pegawai_tetap' => 'nullable|integer',
            'pegawai_tidak_tetap' => 'nullable|integer',
            'pendidikan_pegawai' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        // -- PERBAIKAN DI SINI --
        // Atur nilai default 0 untuk kolom angka jika kosong
        $validatedData['anggota_l'] = $request->anggota_l ?? 0;
        $validatedData['anggota_p'] = $request->anggota_p ?? 0;
        $validatedData['total_anggota'] = $request->total_anggota ?? 0;
        $validatedData['pegawai_tetap'] = $request->pegawai_tetap ?? 0;
        $validatedData['pegawai_tidak_tetap'] = $request->pegawai_tidak_tetap ?? 0;

        Koperasi::create($validatedData);
        return redirect()->route('koperasi.create')->with('success', 'Data Koperasi Berhasil Disimpan!');
    }

    public function edit(Koperasi $koperasi)
    {
        return view('koperasi.edit', ['koperasi' => $koperasi]);
    }

    public function update(Request $request, Koperasi $koperasi)
    {
        $validatedData = $request->validate([
            'nama_koperasi' => 'required|string|max:255',
            // ... (tambahkan aturan validasi lengkap seperti di store)
        ]);
        
        // -- PERBAIKAN DI SINI JUGA --
        // Atur nilai default 0 untuk kolom angka jika kosong
        $validatedData['anggota_l'] = $request->anggota_l ?? 0;
        $validatedData['anggota_p'] = $request->anggota_p ?? 0;
        $validatedData['total_anggota'] = $request->total_anggota ?? 0;
        $validatedData['pegawai_tetap'] = $request->pegawai_tetap ?? 0;
        $validatedData['pegawai_tidak_tetap'] = $request->pegawai_tidak_tetap ?? 0;

        // Handle checkbox
        if (!$request->has('jenis_koperasi')) {
            $validatedData['jenis_koperasi'] = null;
        }

        $koperasi->update($validatedData);
        return redirect()->route('koperasi.index')->with('success', 'Data Koperasi berhasil diperbarui!');
    }

    public function destroy(Koperasi $koperasi)
    {
        $koperasi->delete();
        return redirect()->route('koperasi.index')->with('success', 'Data Koperasi berhasil dihapus!');
    }
}