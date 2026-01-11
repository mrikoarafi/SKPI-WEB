
@extends('master')

@section('title')
    <title>{{$judul}}</title>
@endsection

@section('content-master')

    <!-- Untuk Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="font-weight-bold">{{$judul}}</h1>
                </div>
            </div>
        </div>
    </div>
    <!-- Untuk Content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12" style="margin-bottom: 8px;">

                    @if (session()->has("success"))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session()->get('success')}};
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>

                    @endif
                    @if (session()->has("failed"))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session()->get('failed')}};
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                        <!--
                            tahun-akademik adalah nama route
                            create adalah nama class yang akan dipanggil
                        -->
                        <a href="{{ URL('url-dosen/create') }}" class="btn btn-success"><i class="fa fa-plus"></i> Tambah Data Dosen</a>


                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="box-body">
                        <table id="example1" class="table table-bordered table-hover">
                          <thead>
                          <tr>
                            <th>ID</th>
                            <th>NIDN</th>
                            <th>Nama Dosen</th>
                            <th>Telp</th>
                            <th>email</th>
                            <th>Alamat</th>
                            <th>Created_at</th>
                            <th>Updated_at</th>
                            <th>Tools</th>
                          </tr>
                          </thead>

                          <tbody>

                            @foreach ($dosen as $index => $item)
                            <tr>
                                <td>{{ $index+1}}</td>
                                <td>{{ $item->nidn}}</td>
                                <td>{{ $item->nama}}</td>
                                <td>{{ $item->telp}}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->alamat}}</td>
                                <td>{{ $item->created_at}}</td>
                                <td>{{ $item->updated_at}}</td>

                                <td>
                                    <div class="d-flex">
                                        <a href="{{route('url-dosen.edit',$item->id)}}" class="btn btn-success btn-xs"><i class="fas fa-edit"></i></a>
                                        <a href="{{route('url-dosen.destroy', $item->id)}}" class="btn btn-danger btn-xs" onclick="javascript: return confirm('Anda yakin hapus data?')" ><i class="fas fa-trash"></i></a>
                                    </td>
                              </tr>
                              @endforeach

                          </tbody>
                        </table>
                      </div>
                      {{--digunakan untuk menampilkan paganation --}}
                      {{ $dosen->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection

