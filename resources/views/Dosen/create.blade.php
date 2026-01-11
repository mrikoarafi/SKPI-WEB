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
                <form class="form-horizontal" class="form-control" method="post" action="{{route('url-dosen.store')}}" enctype="multipart/form-data">
                    @csrf
                    @method('POST')
                    <div class="box-body">
                        <div class="form-group">
                            <label for="nidn" class="col-sm-2 control-label">NIDN</label>
                            <div class="col-sm-10">
                                <input type="text" name="nidn" class="form-control @error('nidn')
                                is-invalid
                                @enderror" value="{{old('nidn')}}" placeholder="NIDN" autofocus='true'  >

                                @error('nidn')
                                <div class="invalid-feedback">
                                    {{$message}}
                                </div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="nmdosen" class="col-sm-2 control-label">Nama Dosen</label>
                            <div class="col-sm-10">
                                <input type="text" name="nmdosen" class="form-control @error('nmdosen')
                                is-invalid
                                @enderror"  value="{{old('nmdosen')}}" placeholder="Nama Dosen..." >

                                @error('nmdosen')
                                <div class="invalid-feedback">
                                    {{$message}}
                                </div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="telp" class="col-sm-2 control-label">Nomor Telp</label>
                            <div class="col-sm-10">
                                <input type="text" name="telp" class="form-control @error('telp')
                                is-invalid
                                @enderror"  value="{{old('telp')}}" placeholder="Input Nomor Telp.." >

                                @error('telp')
                                <div class="invalid-feedback">
                                    {{$message}}
                                </div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="email" class="col-sm-2 control-label">Nama Email</label>
                            <div class="col-sm-10">
                                <input type="email" name="email" class="form-control @error('email')
                                is-invalid
                                @enderror"  value="{{old('email')}}" placeholder="Input Nama email.." >

                                @error('email')
                                <div class="invalid-feedback">
                                    {{$message}}
                                </div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <div class="col-sm-10">
                                 <textarea type="text" name="alamat" class="form-control" @error('alamat')
                                 is-invalid
                                 @enderror"  value="{{old('alamat')}}"  ></textarea>
                                 @error('alamat')
                                 <div class="invalid-feedback">
                                     {{$message}}
                                 </div>
                                 @enderror
                            </div>
                        </div>
                 </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                    <div class="col-sm-2"></div>
                    <div class="col-sm-10">
                        <a class="btn btn-warning" href="{{ route('url-mahasiswa.index') }}"><i class="fa fa-arrow-left "></i> Cancel</a>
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



