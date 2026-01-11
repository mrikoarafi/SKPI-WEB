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
<div class="row">
<div class="col-md-12">

<div class="box box-info">
<div class="box-header with-border"></div>

<form class="form-horizontal" method="POST" action="{{ route('url-mahasiswa.update', $mahasiswa->id) }}">
@csrf
@method('PUT')

<div class="box-body">

{{-- NIM --}}
<div class="form-group">
    <label class="col-sm-2 control-label">NIM</label>
    <div class="col-sm-10">
        <input type="text" name="nim" class="form-control" value="{{ old('nim', $mahasiswa->nim) }}" required>
    </div>
</div>

{{-- Nama --}}
<div class="form-group">
    <label class="col-sm-2 control-label">Nama</label>
    <div class="col-sm-10">
        <input type="text" name="nama" class="form-control" value="{{ old('nama', $mahasiswa->nama) }}" required>
    </div>
</div>

{{-- Jenis Kelamin --}}
<div class="form-group">
    <label class="col-sm-2 control-label">Jenis Kelamin</label>
    <div class="col-sm-10">
        <label>
            <input type="radio" name="jenis_kelamin" value="L"
            {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'L' ? 'checked' : '' }}>
            Laki-laki
        </label>

        <label class="ml-3">
            <input type="radio" name="jenis_kelamin" value="P"
            {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'P' ? 'checked' : '' }}>
            Perempuan
        </label>
    </div>
</div>

{{-- Tempat Lahir --}}
<div class="form-group">
    <label class="col-sm-2 control-label">Tempat Lahir</label>
    <div class="col-sm-10">
        <input type="text" name="tempat_lahir" class="form-control"
               value="{{ old('tempat_lahir', $mahasiswa->tempat_lahir) }}" required>
    </div>
</div>

{{-- Tanggal Lahir --}}
<div class="form-group">
    <label class="col-sm-2 control-label">Tanggal Lahir</label>
    <div class="col-sm-10">
        <input type="date" name="tanggal_lahir" class="form-control"
               value="{{ old('tanggal_lahir', $mahasiswa->tanggal_lahir) }}">
    </div>
</div>

{{-- Jurusan --}}
<div class="form-group">
    <label class="col-sm-2 control-label">Jurusan</label>
    <div class="col-sm-10">
        <select name="jurusan" class="form-control" required>
            <option value="">-- Pilih Jurusan --</option>
            @php
                $jurusanList = [
                    'Teknik Mesin',
                    'Teknik Sipil',
                    'Teknik Informatika',
                    'Teknik Elektro',
                    'Sistem Informasi'
                ];
            @endphp

            @foreach($jurusanList as $j)
                <option value="{{ $j }}"
                    {{ old('jurusan', $mahasiswa->jurusan) == $j ? 'selected' : '' }}>
                    {{ $j }}
                </option>
            @endforeach
        </select>
    </div>
</div>

{{-- IPK --}}
<div class="form-group">
    <label class="col-sm-2 control-label">IPK</label>
    <div class="col-sm-10">
        <input type="text" name="ipk" class="form-control"
               value="{{ old('ipk', $mahasiswa->ipk) }}">
    </div>
</div>

{{-- Alamat --}}
<div class="form-group">
    <label class="col-sm-2 control-label">Alamat</label>
    <div class="col-sm-10">
        <textarea name="alamat" class="form-control">{{ old('alamat', $mahasiswa->alamat) }}</textarea>
    </div>
</div>

</div>

<div class="box-footer">
    <a class="btn btn-warning" href="{{ route('url-mahasiswa.index') }}">
        <i class="fa fa-arrow-left"></i> Cancel
    </a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</div>

</form>

</div>
</div>
</div>
</div>
</div>
@endsection
