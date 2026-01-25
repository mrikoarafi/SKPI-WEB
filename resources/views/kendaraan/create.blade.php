@extends('master')

@section('title')
<title>{{ $judul }}</title>
@endsection

@section('content-master')

<div class="content-header">
    <div class="container-fluid">
        <h1 class="font-weight-bold">{{ $judul }}</h1>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <form method="POST" action="{{ route('url-kendaraan.store') }}">
            @csrf

            <!-- Nama -->
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control"
                    value="{{ old('nama') }}">
            </div>

            <!-- Merk -->
            <div class="form-group">
                <label>Merk</label>
                <input type="text" name="merk" class="form-control"
                    value="{{ old('merk') }}">
            </div>

            <!-- Tahun Pembuatan -->
            <div class="form-group">
                <label>Tahun Pembuatan</label>
                <input type="number" name="tahun_pembuatan" class="form-control"
                    value="{{ old('tahun_pembuatan') }}">
            </div>

            <!-- Tanggal Pembelian -->
            <div class="form-group">
                <label>Tanggal Pembelian</label>
                <input type="date" name="tanggal_pembelian" class="form-control"
                    value="{{ old('tanggal_pembelian') }}">
            </div>

            <!-- Jenis -->
            <div class="form-group">
                <label>Jenis</label>
                <select name="jenis" class="form-control">
                    <option value="">-- Pilih --</option>
                    <option value="mobil" {{ old('jenis')=='mobil'?'selected':'' }}>Mobil</option>
                    <option value="motor" {{ old('jenis')=='motor'?'selected':'' }}>Motor</option>
                </select>
            </div>

            <!-- Kondisi -->
            <div class="form-group">
                <label>Kondisi</label><br>
                <label>
                    <input type="radio" name="kondisi" value="baru"
                        {{ old('kondisi','baru')=='baru'?'checked':'' }}>
                    Baru
                </label>
                <label class="ml-3">
                    <input type="radio" name="kondisi" value="bekas"
                        {{ old('kondisi')=='bekas'?'checked':'' }}>
                    Bekas
                </label>
            </div>

            <!-- Deskripsi -->
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ old('deskripsi') }}</textarea>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('url-kendaraan.index') }}" class="btn btn-warning">Kembali</a>
        </form>
    </div>
</div>
@endsection