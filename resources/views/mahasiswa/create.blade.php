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
                <form class="form-horizontal" class="form-control" method="post" action="{{route('url-mahasiswa.store')}}" enctype="multipart/form-data">
                    @csrf
                    @method('POST')
                    <div class="box-body">
                        <div class="form-group">
                            <label for="nimnmmahasiswa" class="col-sm-2 control-label">NIM</label>
                            <div class="col-sm-10">
                                <input type="text" name="nim" class="form-control @error('nim')
                                is-invalid
                                @enderror" value="{{old('nim')}}" placeholder="NIM" autofocus='true'  >

                                @error('nim')
                                <div class="invalid-feedback">
                                    {{$message}}
                                </div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="nmmahasiswa" class="col-sm-2 control-label">Nama Mahasiswa</label>
                            <div class="col-sm-10">
                                <input type="text" name="nmmahasiswa" class="form-control @error('nmmahasiswa')
                                is-invalid
                                @enderror"  value="{{old('nmmahasiswa')}}" placeholder="Nama Mahasiswa..." >

                                @error('nmmahasiswa')
                                <div class="invalid-feedback">
                                    {{$message}}
                                </div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Jenis Kelamin  :  </label>
                            <div class="form-check-inline">
                                <label class="form-check-label">
                                  <input type="radio" class="form-check-input" name="optjeniskelamin" value="L" checked>Laki laki
                                </label>
                              </div>
                              <div class="form-check-inline">
                                <label class="form-check-label">
                                  <input type="radio" class="form-check-input" name="optjeniskelamin" value="P">Perempuan
                                </label>
                              </div>
                        </div>
                        <div class="form-group">
                            <label for="tmplahir" class="col-sm-2 control-label">Tempat Lahir</label>
                            <div class="col-sm-10">
                                <input type="text" name="tmplahir" class="form-control @error('tmplahir')
                                is-invalid
                                @enderror"  value="{{old('tmplahir')}}" placeholder="Tempat Lahir.." >

                                @error('tmplahir')
                                <div class="invalid-feedback">
                                    {{$message}}
                                </div>
                                @enderror
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="tgllahir" class="col-sm-2 control-label">Tanggal Lahir</label>
                            <div class="col-sm-10">
                                <input type="date" name="tgllahir" class="form-control @error('tgllahir')
                                is-invalid
                                @enderror"  value="{{old('tgllahir')}}"  >

                                @error('tgllahir')
                                <div class="invalid-feedback">
                                    {{$message}}
                                </div>
                                @enderror
                            </div>
                        </div>


                        <div class="form-group">
                            <label>Jurusan</label>
                            <div class="col-sm-10">
                                <select name="jurusan" class="form-control"  @error('jurusan')
                                is-invalid
                                @enderror"  value="{{old('jurusan')}}"  >
                                    <option>--</option>
                                    <option>Teknik Mesin</option>
                                    <option>Teknik Sipil</option>
                                    <option>Teknik Informatika</option>
                                    <option>Teknik Elektro</option>
                                    <option>Sistem Informasi</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="ipk" class="col-sm-2 control-label">IPK</label>
                            <div class="col-sm-10">
                                <input type="text" name="ipk" class="form-control @error('ipk')
                                is-invalid
                                @enderror"  value="{{old('ipk')}}"  >

                                @error('ipk')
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
                </form>                </div>
            </div>

            </div>
        </div>
    </div>
@endsection



