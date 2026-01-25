<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('kendaraan.index', [
            'judul' => 'Data Kendaraan',
            'kendaraan' => Kendaraan::paginate(10)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kendaraan.create', [
            'judul' => 'Tambah Data Kendaraan'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama'               => 'required|string|max:10',
            'merk'               => 'required|string|max:10',
            'tahun_pembuatan'    => 'required|digits:4|integer',
            'tanggal_pembelian'  => 'required|date',
            'jenis'              => 'required|in:mobil,motor',
            'kondisi'            => 'required|in:baru,bekas',
            'deskripsi'          => 'required|string',
        ], [
            'nama.required'              => 'Nama tidak boleh kosong',
            'merk.required'              => 'Merk tidak boleh kosong',
            'tahun_pembuatan.required'   => 'Tahun pembuatan wajib diisi',
            'tanggal_pembelian.required' => 'Tanggal pembelian wajib diisi',
            'jenis.required'             => 'Jenis wajib dipilih',
            'kondisi.required'           => 'Kondisi wajib dipilih',
        ]);

        Kendaraan::create([
            'nama'               => $request->nama,
            'merk'               => $request->merk,
            'tahun_pembuatan'    => $request->tahun_pembuatan,
            'tanggal_pembelian'  => $request->tanggal_pembelian,
            'jenis'              => $request->jenis,
            'kondisi'            => $request->kondisi,
            'deskripsi'          => $request->deskripsi,
        ]);

        return redirect()
            ->route('url-kendaraan.index')
            ->with('success', 'Data berhasil disimpan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('kendaraan.edit', [
            'judul' => 'Edit Data Kendaraan',
            'kendaraan' => Kendaraan::findOrFail($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama'               => 'required|string|max:10',
            'merk'               => 'required|string|max:10',
            'tahun_pembuatan'    => 'required|digits:4|integer',
            'tanggal_pembelian'  => 'required|date',
            'jenis'              => 'required|in:mobil,motor',
            'kondisi'            => 'required|in:baru,bekas',
            'deskripsi'          => 'required|string',
        ]);

        $kendaraan = Kendaraan::findOrFail($id);

        $kendaraan->update([
            'nama'               => $request->nama,
            'merk'               => $request->merk,
            'tahun_pembuatan'    => $request->tahun_pembuatan,
            'tanggal_pembelian'  => $request->tanggal_pembelian,
            'jenis'              => $request->jenis,
            'kondisi'            => $request->kondisi,
            'deskripsi'          => $request->deskripsi,
        ]);

        return redirect()
            ->route('url-kendaraan.index')
            ->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Kendaraan::destroy($id);

        return redirect()
            ->route('url-kendaraan.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
