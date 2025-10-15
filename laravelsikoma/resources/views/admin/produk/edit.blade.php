@extends('admin.template')
@section('content')
    <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary btn-sm text-white mb-2"><i
            class="fas fa-angles-left"></i>Kembali</a>

    <div class="white-box">
        <h3 class="box-title mb-4">Edit Produk</h3>

        <form id="formEditProduk" action="{{ route('admin.produk.update', $produk->id) }}" method="post"
            enctype="multipart/form-data">

            @method('PUT')
            @csrf

            <center>
                <img id="preview-foto" src="{{ asset('uploads/produk/' . $produk->foto) }}" alt="foto produk"
                    class="img-fluid mb-5" style="max-height: 120px;">
            </center>

            <div class="row">
                <div class="col-lg-6">
                    <div class="form-group mb-3">
                        <label for="nama" class="form-label">Nama produk</label>
                        <input type="text" name="nama" id="nama" class="form-control" value="{{ $produk->nama }}"
                            required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select name="kategori" id="kategori" class="form-select">
                            <option value="">- Pilih Kategori -</option>
                            @foreach ($kategori as $item)
                                <option value="{{ $item->id }}" {{ $produk->kategori == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="jenisKelamin" class="form-label">Jenis Kelamin</label>
                        <select name="jenisKelamin" id="jenisKelamin" class="form-select">
                            <option value="">- Jenis Kelamin -</option>
                            <option value="Jantan" {{ $produk->jenisKelamin == 'Jantan' ? 'selected' : '' }}>Jantan
                            </option>
                            <option value="Betina" {{ $produk->jenisKelamin == 'Betina' ? 'selected' : '' }}>Betina
                            </option>
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="usia" class="form-label">Usia</label>
                        <input type="text" name="usia" id="usia" class="form-control" value="{{ $produk->usia }}"
                            required>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="form-group mb-3">
                        <label for="steril" class="form-label">Steril</label>
                        <input type="text" class="form-control" name="steril" id="steril"
                            value="{{ $produk->steril }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="lokasi" class="form-label">Lokasi</label>
                        <input type="text" class="form-control" name="lokasi" id="lokasi"
                            value="{{ $produk->lokasi }}" required>
                    </div>

                    <div class="form-group mb-3">
                        <label for="vaksin" class="form-label">Vaksin</label>
                        <input type="text" class="form-control" name="vaksin" id="vaksin"
                            value="{{ $produk->vaksin }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto</label><br>
                        <input type="file" class="form-control" name="foto" id="foto">
                    </div>
                </div>
            </div>

            <div class="form-group mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required>{{ $produk->deskripsi }}</textarea>
                <script>
                    CKEDITOR.replace('deskripsi');
                </script>
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Produk</button>
        </form>
    </div>



    <!-- Modal tambah -->
    <div class="modal fade" id="tambahModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="tambahModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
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
                                value="{{ $produk->nama }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" id="keterangan" rows="3" required>{{ $produk->nama }}</textarea>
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
                <div class="box-title mb-3">Galeri Produk</div>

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
                                        <form action="{{ route('admin.galeri.destroy', $item->id) }}" method="POST"
                                            style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin ingin menghapus gambar ini?')">Hapus</button>
                                        </form>

                                        <!-- Modal Edit -->
                                        <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1"
                                            aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true"
                                            data-bs-backdrop="static">
                                            <div class="modal-dialog">
                                                <form action="{{ route('admin.galeri.update', $item->id) }}"
                                                    method="POST" enctype="multipart/form-data">
                                                    @csrf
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
