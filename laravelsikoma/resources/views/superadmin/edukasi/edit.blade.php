@extends('superadmin.template')
@section('content')
    <a href="{{ route('superadmin.edukasi.index') }}" class="btn btn-secondary btn-sm text-white mb-2"><i
            class="fas fa-angles-left"></i>Kembali</a>

    <div class="white-box">
        <h3 class="box-title mb-4">Edit Edukasi</h3>

        <form id="formEditProduk" action="{{ route('superadmin.edukasi.update', $edukasi->id) }}" method="post"
            enctype="multipart/form-data">

            @method('PUT')


            <center>
                <img id="preview-foto" src="{{ asset('uploads/edukasi/' . $edukasi->foto) }}" alt="foto produk"
                    class="img-fluid mb-5" style="max-height: 120px;">
            </center>

            <div class="row">
                <div class="col-lg-6">
                    <div class="form-group mb-3">
                        <label for="judul" class="form-label">Judul</label>
                        <input type="text" name="judul" id="judul" class="form-control"
                            value="{{ $edukasi->judul }}" required>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select class="form-select" name="kategori" id="kategori" required>
                            <option value="" selected>- Kategori -</option>
                            <option value="Satwa" {{ $edukasi->kategori == 'Satwa' ? 'selected' : '' }}>Jenis TSL
                                dilindungi</option>
                            <option value="Executive" {{ $edukasi->kategori == 'Executive' ? 'selected' : '' }}>Executive
                                Summary</option>
                        </select>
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
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required>{{ $edukasi->deskripsi }}</textarea>
                <script>
                    CKEDITOR.replace('deskripsi');
                </script>
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
        </form>
    </div>



    <!-- Modal tambah -->
    <div class="modal fade" id="tambahModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="tambahModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('superadmin.galeri.store') }}" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="keygaleri" value="{{ $edukasi->keygaleri }}">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahModalLabel">Tambah Galeri</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar</label>
                            <input type="file" name="gambar" class="form-control" id="gambar" required>
                        </div>
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul</label>
                            <input type="text" name="judul" class="form-control" id="judul"
                                value="{{ $edukasi->nama }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" id="keterangan" rows="3" required>{{ $edukasi->nama }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- End Modal -->


    <div class="row">
        <div class="col-12">
            <button class="btn btn-sm btn-primary float-end" data-bs-target="#tambahModal" data-bs-toggle="modal">+
                Galeri</button>
            <div class="white-box">
                <div class="box-title mb-3">Galeri edukasi</div>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Gambar</th>
                                <th>Judul</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($galeri as $item)
                                <tr>
                                    <td>
                                        <img src="{{ asset('uploads/galeri/' . $item->gambar) }}" alt="Gambar"
                                            width="200">
                                    </td>
                                    <td>{{ $item->judul }}</td>
                                    <td>{{ $item->keterangan }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                            data-bs-target="#editModal{{ $item->id }}">Edit</button>
                                        <form action="{{ route('superadmin.galeri.destroy', $item->id) }}" method="POST"
                                            style="display: inline;">

                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin ingin menghapus gambar ini?')">Hapus</button>
                                        </form>

                                        <!-- Modal Edit -->
                                        <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1"
                                            aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true"
                                            data-bs-backdrop="static">
                                            <div class="modal-dialog">
                                                <form action="{{ route('superadmin.galeri.update', $item->id) }}"
                                                    method="POST" enctype="multipart/form-data">

                                                    @method('PUT')
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"
                                                                id="editModalLabel{{ $item->id }}">
                                                                Edit
                                                                Galeri</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label for="gambar{{ $item->id }}"
                                                                    class="form-label">Gambar
                                                                    (biarkan kosong jika tidak diubah)
                                                                </label>
                                                                <input type="file" name="gambar" class="form-control"
                                                                    id="gambar{{ $item->id }}">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="judul{{ $item->id }}"
                                                                    class="form-label">Judul</label>
                                                                <input type="text" name="judul" class="form-control"
                                                                    id="judul{{ $item->id }}"
                                                                    value="{{ $item->judul }}">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="keterangan{{ $item->id }}"
                                                                    class="form-label">Keterangan</label>
                                                                <textarea name="keterangan" class="form-control" id="keterangan{{ $item->id }}" rows="3">{{ $item->keterangan }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-primary">Simpan
                                                                Perubahan</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <!-- End Modal -->
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
