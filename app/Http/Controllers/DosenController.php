<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        return view('dosen.index', [
            'judul' => 'Data Dosen',
            'dosen' => Dosen::paginate(5)
        ]);
    }

    public function create()
    {
        return view('dosen.create', [
            'judul' => 'Tambah Data Dosen'
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nidn'    => 'required|min:10|max:10|unique:dosens,nidn',
            'nmdosen' => 'required',
            'telp'    => 'required',
            'email'   => 'required|email',
            'alamat'  => 'required',
        ], [
            'nidn.required'    => 'NIDN Tidak Boleh Kosong',
            'nidn.unique'      => 'NIDN Sudah Ada',
            'nidn.min'         => 'NIDN Harus 10 digit',
            'nidn.max'         => 'NIDN Harus 10 digit',
            'nmdosen.required' => 'Nama Tidak Boleh Kosong',
            'telp.required'   => 'No Telp Tidak Boleh Kosong',
            'email.required'  => 'Email Tidak Boleh Kosong',
            'email.email'     => 'Format Email Tidak Valid',
            'alamat.required' => 'Alamat Tidak Boleh Kosong',
        ]);

        Dosen::create([
            'nidn'   => $request->nidn,
            'nama'   => $request->nmdosen,
            'telp'   => $request->telp,
            'email'  => $request->email,
            'alamat' => $request->alamat,
        ]);

        return redirect()
            ->route('url-dosen.index')
            ->with('success', 'Data berhasil disimpan');
    }

    public function edit($id)
    {
        return view('dosen.edit', [
            'judul' => 'Edit Data Dosen',
            'dosen' => Dosen::findOrFail($id)
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nidn'    => 'required|min:10|max:10|unique:dosens,nidn,' . $id,
            'nmdosen' => 'required',
            'telp'    => 'required',
            'email'   => 'required|email',
            'alamat'  => 'required',
        ], [
            'nidn.required'    => 'NIDN Tidak Boleh Kosong',
            'nidn.unique'      => 'NIDN Sudah Ada',
            'nidn.min'         => 'NIDN Harus 10 digit',
            'nidn.max'         => 'NIDN Harus 10 digit',
            'nmdosen.required' => 'Nama Tidak Boleh Kosong',
            'telp.required'   => 'No Telp Tidak Boleh Kosong',
            'email.required'  => 'Email Tidak Boleh Kosong',
            'email.email'     => 'Format Email Tidak Valid',
            'alamat.required' => 'Alamat Tidak Boleh Kosong',
        ]);

        $dosen = Dosen::findOrFail($id);

        $dosen->update([
            'nidn'   => $request->nidn,
            'nama'   => $request->nmdosen,
            'telp'   => $request->telp,
            'email'  => $request->email,
            'alamat' => $request->alamat,
        ]);

        return redirect()
            ->route('url-dosen.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Dosen::destroy($id);
        return redirect()
            ->route('url-dosen.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
