<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        return view('mahasiswa.index', [
            'judul' => 'Data Mahasiswa',
            'mahasiswa' => Mahasiswa::paginate(5)
        ]);
    }

    public function create()
    {
        return view('mahasiswa.create', [
            'judul' => 'Tambah Data Mahasiswa'
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|min:11|max:11|unique:mahasiswas,nim',
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'jurusan' => 'required',
            'ipk' => 'required|numeric|between:0,4',
            'alamat' => 'required',
        ], [
            'nim.required' => 'NIM tidak boleh kosong',
            'nim.unique' => 'NIM sudah terdaftar',
            'nim.min' => 'NIM harus 11 digit',
            'nim.max' => 'NIM harus 11 digit',
            'nama.required' => 'Nama tidak boleh kosong',
            'jenis_kelamin.required' => 'Jenis kelamin tidak boleh kosong',
            'tempat_lahir.required' => 'Tempat lahir tidak boleh kosong',
            'tanggal_lahir.required' => 'Tanggal lahir tidak boleh kosong',
            'jurusan.required' => 'Jurusan tidak boleh kosong',
            'ipk.required' => 'IPK tidak boleh kosong',
            'ipk.numeric' => 'IPK harus berupa angka',
            'ipk.between' => 'IPK harus antara 0 dan 4',
            'alamat.required' => 'Alamat tidak boleh kosong',
        ]);

        Mahasiswa::create([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jurusan' => $request->jurusan,
            'ipk' => $request->ipk,
            'alamat' => $request->alamat,
        ]);

        return redirect()
            ->route('url-mahasiswa.index')
            ->with('success', 'Data berhasil disimpan');
    }

    public function edit($id)
    {
        return view('mahasiswa.edit', [
            'judul' => 'Edit Data Mahasiswa',
            'mahasiswa' => Mahasiswa::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nim' => 'required|min:11|max:11|unique:mahasiswas,nim,' . $id,
            'nama' => 'required',
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'jurusan' => 'required',
            'ipk' => 'required|numeric|between:0,4',
            'alamat' => 'required',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($id);

        $mahasiswa->update([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jurusan' => $request->jurusan,
            'ipk' => $request->ipk,
            'alamat' => $request->alamat,
        ]);

        return redirect()
            ->route('url-mahasiswa.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Mahasiswa::destroy($id);

        return redirect()
            ->route('url-mahasiswa.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
