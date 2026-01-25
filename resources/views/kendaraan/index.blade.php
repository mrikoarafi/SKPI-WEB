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

        {{-- Alert Success --}}
        @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
        </div>
        @endif

        {{-- Button Tambah --}}
        <div class="mb-3">
            <a href="{{ route('url-kendaraan.create') }}" class="btn btn-success">
                <i class="fa fa-plus"></i> Tambah Data Kendaraan
            </a>
        </div>

        {{-- Tabel --}}
        <div class="box-body">
            <table class="table table-bordered table-hover bg-white">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Merk</th>
                        <th>Tahun Pembuatan</th>
                        <th>Tanggal Pembelian</th>
                        <th>Jenis</th>
                        <th>Kondisi</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kendaraan as $item)
                    <tr>
                        <td>{{ $loop->iteration + ($kendaraan->currentPage()-1) * $kendaraan->perPage() }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->merk }}</td>
                        <td>{{ $item->tahun_pembuatan }}</td>
                        <td>{{ $item->tanggal_pembelian }}</td>
                        <td class="text-capitalize">{{ $item->jenis }}</td>
                        <td class="text-capitalize">{{ $item->kondisi }}</td>
                        <td>{{ $item->deskripsi }}</td>
                        <td>
                            <a href="{{ route('url-kendaraan.edit', $item->id) }}" class="btn btn-warning btn-xs">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('url-kendaraan.destroy', $item->id) }}"
                                method="POST"
                                style="display:inline-block"
                                onsubmit="return confirm('Yakin hapus data?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-xs">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center">Data kendaraan kosong</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $kendaraan->links() }}
        </div>

    </div>
</div>
@endsection