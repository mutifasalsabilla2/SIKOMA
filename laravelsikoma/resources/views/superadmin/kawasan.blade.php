@extends('superadmin.template')
@section('content')
    <div class="white-box">
        <h3 class="box-title mb-4">Kawasan Konservasi</h3>

        <form id="formEditProduk" action="{{ route('superadmin.kawasan.update', $kawasan->id) }}" method="post"
            enctype="multipart/form-data">

            @method('PUT')
            @csrf

            <center>
                <img id="preview-foto" src="{{ asset('img/' . $kawasan->gambar) }}" alt="foto kawasan konservasi"
                    class="img-fluid mb-5" style="max-height: 120px;">
            </center>

            <div class="row">
                <div class="col-lg-6">
                    <div class="form-group mb-3">
                        <label for="luasKawasan" class="form-label">Luas kawasan</label>
                        <input type="text" name="luasKawasan" id="luasKawasan" class="form-control"
                            value="{{ $kawasan->luasKawasan }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="jenisKawasan" class="form-label">Jenis kawasan</label>
                        <input type="text" name="jenisKawasan" id="jenisKawasan" class="form-control"
                            value="{{ $kawasan->jenisKawasan }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="kondisi" class="form-label">Kondisi</label>
                        <input type="text" name="kondisi" id="kondisi" class="form-control"
                            value="{{ $kawasan->kondisi }}" required>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="form-group mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea name="alamat" id="alamat" class="form-control" rows="4" required>{{ $kawasan->alamat }}</textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label for="status" class="form-label">status</label>
                        <textarea name="status" id="status" class="form-control" rows="4" required>{{ $kawasan->status }}</textarea>
                    </div>
                </div>

                <div class="col-12">
                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto</label><br>
                        <input type="file" class="form-control" name="foto" id="foto">
                    </div>
                </div>
            </div>

            <div class="form-group mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required>{{ $kawasan->deskripsi }}</textarea>
                <script>
                    CKEDITOR.replace('deskripsi');
                </script>
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
        </form>
    </div>
@endsection
