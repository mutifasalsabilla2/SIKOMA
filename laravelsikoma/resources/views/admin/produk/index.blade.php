@extends('admin.template')
@section('content')
    <div class="row">
        <div class="col-12">
            @if (hasPermission('produk', 'create'))
                <a href="#tambahProduk" type="button" data-bs-toggle="modal" class="btn btn-primary btn-sm float-end">+
                    Produk</a>
            @endif
            <div class="white-box">
                <div class="box-title mb-3">Produk Terdaftar</div>

                <div class="table-responsive">
                    <table id="dataTables" class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Kategori</th>
                                <th>Jenis Kelamin</th>
                                <th>Usia</th>
                                <th>Steril</th>
                                <th>Vaksin</th>
                                <th>Lokasi</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produk as $s)
                                <tr class="align-middle">
                                    <td>{{ $loop->iteration }}.</td>
                                    <td class="text-capitalize">{{ $s->nama }} </td>
                                    <td class="text-capitalize">{{ $s->getKategori->nama ?? 'Belum ditentukan' }}</td>
                                    <td class="text-capitalize">{{ $s->jenisKelamin }} </td>
                                    <td class="text-capitalize">{{ $s->usia }} </td>
                                    <td class="text-capitalize">{{ $s->steril }} </td>
                                    <td class="text-capitalize">{{ $s->vaksin }} </td>
                                    <td class="text-capitalize">{{ $s->lokasi }} </td>
                                    <td class="text-capitalize">
                                        <div
                                            style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis;">
                                            {!! $s->deskripsi !!}
                                        </div>
                                    </td>
                                    <td>
                                        @if (hasPermission('produk', 'update'))
                                            <a href="{{ route('admin.produk.edit', $s->id) }}"
                                                class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endif

                                        @if (hasPermission('produk', 'delete'))
                                            <form id="delete-form-{{ $s->id }}"
                                                action="{{ route('admin.produk.destroy', $s->id) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger btn-sm text-white"
                                                    onclick="confirmDelete({{ $s->id }})">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal Tambah Produk -->
    <div class="modal fade" id="tambahProduk" tabindex="-1" data-bs-backdrop="static" aria-labelledby="tambahProdukLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg"> {{-- pakai modal-lg biar lebih lebar --}}
            <form id="formtambahProduk" method="POST" action="{{ route('admin.produk.store') }}"
                enctype="multipart/form-data">
                @csrf

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahProdukLabel">Tambah Data Produk</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nama" class="form-label">Nama Produk</label>
                                <input type="text" class="form-control" name="nama" id="nama" required>
                            </div>
                            <div class="col-md-6">
                                <label for="kategori" class="form-label">Kategori</label>
                                <select name="kategori" id="kategori" class="form-select" required>
                                    <option value="" selected>- Pilih Kategori -</option>
                                    @foreach ($kategori as $item)
                                        <option value="{{ $item->id }}">{{ $item->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="jenisKelamin" class="form-label">Jenis Kelamin</label>
                                <select name="jenisKelamin" id="jenisKelamin" class="form-select" required>
                                    <option value="" selected>- Jenis Kelamin -</option>
                                    <option value="Jantan">Jantan</option>
                                    <option value="Betina">Betina</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="usia" class="form-label">Usia</label>
                                <input type="text" class="form-control" name="usia" id="usia" required>
                            </div>
                            <div class="col-md-6">
                                <label for="steril" class="form-label">Steril</label>
                                <input type="text" class="form-control" name="steril" id="steril" required>
                            </div>
                            <div class="col-md-6">
                                <label for="vaksin" class="form-label">Vaksin</label>
                                <input type="text" class="form-control" name="vaksin" id="vaksin" required>
                            </div>
                            <div class="col-md-6">
                                <label for="lokasi" class="form-label">Lokasi</label>
                                <input type="text" class="form-control" name="lokasi" id="lokasi" required>
                            </div>
                            <div class="col-md-6">
                                <label for="foto" class="form-label">Foto</label>
                                <input type="file" class="form-control" name="foto" id="foto" required>
                            </div>
                            <div class="mb-3">
                                <label for="galeri" class="form-label">Upload Galeri</label>
                                <input type="file" name="galeri[]" id="galeri" class="form-control"
                                    accept="image/*" multiple>
                                <small class="text-muted">Bisa upload lebih dari satu foto</small>
                            </div>
                            <div class="col-12">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required></textarea>
                                <script>
                                    CKEDITOR.replace('deskripsi');
                                </script>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
