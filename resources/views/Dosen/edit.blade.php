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
            <!-- right column -->
            <div class="col-md-12">
                <!-- Horizontal Form -->
                <div class="box box-info">
                <div class="box-header with-border">
                    <!--<h3 class="box-title">---------</h3> -->
                </div>
                <!-- /.box-header -->
                <!-- form start -->
                <form class="form-horizontal" method="post" action="{{route('url-dosen.update',$dosen->id)}}">
                    @csrf
                    {{ method_field('PUT') }}
                    <div class="box-body">
                        <div class="form-group">
                            <label for="nidn" class="col-sm-2 control-label">NIDN</label>
                            <div class="col-sm-10">
                                <input type="text" name="nidn" class="form-control" value="{{$dosen->nidn}}" placeholder="Nim..." required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="nama" class="col-sm-2 control-label">Nama dosen</label>
                            <div class="col-sm-10">
                                <input type="text" name="nmdosen" class="form-control" value="{{$dosen->nama}}" placeholder="Nama..." required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="telp" class="col-sm-2 control-label">Nomor Telp</label>
                            <div class="col-sm-10">
                                <input type="text" name="telp" class="form-control" value="{{$dosen->telp}}" placeholder="Nama..." required>
                            </div>
                        </div>   
                        <div class="form-group">
                            <label for="email" class="col-sm-2 control-label">Nama Email</label>
                            <div class="col-sm-10">
                                <input type="email" name="email" class="form-control" value="{{$dosen->email}}" placeholder="Nama..." required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="alamat" class="col-sm-2 control-label">Alamat Dosen</label>
                            <textarea name="alamat"  class="form-control">{{$dosen->alamat}}</textarea>
                        </div>
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                    <div class="col-sm-2"></div>
                    <div class="col-sm-10">
                        <a class="btn btn-warning" href="{{ route('url-dosen.index') }}"><i class="fa fa-arrow-left "></i> Cancel</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                    </div>
                    <!-- /.box-footer -->
                </form>
                </div>
            </div>

            </div>
        </div>
    </div>
@endsection
