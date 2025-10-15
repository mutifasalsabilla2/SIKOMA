@extends('superadmin.template')
@section('content')
    <div class="row">
        <div class="col-12">
            <a href="#tambahedukasi" type="button" data-bs-toggle="modal" class="btn btn-primary btn-sm float-end">+
                Edukasi</a>
            <div class="white-box">
                <div class="box-title mb-3">Edukasi Terdaftar</div>

                <div class="table-responsive">
                    <table id="dataTables" class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Foto</th>
                                <th>Judul</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($edukasi as $s)
                                <tr class="align-middle">
                                    <td>{{ $loop->iteration }}.</td>
                                    <td class="text-capitalize"><img src="{{ asset('uploads/edukasi/' . $s->foto) }}"
                                            alt="Foto edukasi" class="img-fluid" width="100px"></td>
                                    <td class="text-capitalize">{{ $s->judul }} </td>
                                    <td class="text-capitalize">
                                        <div
                                            style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis;">
                                            {!! $s->deskripsi !!}
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('superadmin.edukasi.edit', $s->id) }}"
                                            class="btn btn-warning btn-sm"> <i class="fas fa-edit"></i> </a>

                                        <form id="delete-form-{{ $s->id }}"
                                            action="{{ route('superadmin.edukasi.destroy', $s->id) }}" method="POST"
                                            style="display:inline;">

                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm text-white"
                                                onclick="confirmDelete({{ $s->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal Tambah edukasi -->
    <div class="modal fade" id="tambahedukasi" tabindex="-1" data-bs-backdrop="static" aria-labelledby="tambahedukasiLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg"> {{-- pakai modal-lg biar lebih lebar --}}
            <form id="formtambahedukasi" method="POST" action="{{ route('superadmin.edukasi.store') }}"
                enctype="multipart/form-data">


                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahedukasiLabel">Tambah edukasi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="judul" class="form-label">Judul</label>
                                <input type="text" class="form-control" name="judul" id="judul" required>
                            </div>
                            <div class="col-md-6">
                                <label for="kategori" class="form-label">Kategori</label>
                                <select class="form-select" name="kategori" id="kategori" required>
                                    <option value="" selected>- Kategori -</option>
                                    <option value="Satwa">Jenis TSL dilindungi</option>
                                    <option value="Executive">Executive Summary</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="foto" class="form-label">Foto</label>
                                <input type="file" class="form-control" name="foto" id="foto" required>
                            </div>
                            <div class="col-md-6">
                                <label for="galeri" class="form-label">Upload Galeri</label>
                                <input type="file" name="galeri[]" id="galeri" class="form-control" accept="image/*"
                                    multiple>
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
