@extends('superadmin.template')
@section('content')
    <div class="row">
        <div class="col-12">
            <a href="#tambahperaturan" type="button" data-bs-toggle="modal" class="btn btn-primary btn-sm float-end">+
                Peraturan</a>
            <div class="white-box">
                <h3 class="box-title">Peraturan</h3>
                <div class="table-responsive">
                    <table id="dataTables" class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Deskripsi</th>
                                <th>Tahun - Nomor</th>
                                <th>File</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($peraturan as $w)
                                <tr class="align-middle">
                                    <td>{{ $loop->iteration }}.</td>
                                    <td>{{ $w->nama }}</td>
                                    <td>{{ $w->deskripsi }}</td>
                                    <td>{{ $w->tahun }} - {{ $w->nomor }}</td>
                                    <td><a href="{{ asset('uploads/peraturan/' . $w->file) }}" target="_blank">Lihat
                                            File</a></td>
                                    <td>
                                        <a href="#editperaturan" type="button" data-bs-toggle="modal"
                                            class="btn btn-warning btn-sm" data-id="{{ $w->id }}"
                                            data-nama="{{ $w->nama }}" data-deskripsi="{{ $w->deskripsi }}"
                                            data-tahun="{{ $w->tahun }}" data-nomor="{{ $w->nomor }}"
                                            data-file="{{ $w->file }}"><i class="fas fa-edit"></i></a>

                                        <form id="delete-form-{{ $w->id }}"
                                            action="{{ route('superadmin.peraturan.destroy', $w->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm text-white"
                                                onclick="confirmDelete({{ $w->id }})">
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

    <!-- Modal Tambah peraturan -->
    <div class="modal fade" id="tambahperaturan" data-bs-backdrop="static" tabindex="-1"
        aria-labelledby="tambahperaturanLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('superadmin.peraturan.store') }}" method="POST" enctype="multipart/form-data"
                class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahperaturanLabel">Tambah peraturan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" name="nama" id="nama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <input type="text" name="deskripsi" id="deskripsi" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label for="tahun" class="form-label">Tahun</label>
                                <input type="number" name="tahun" id="tahun" class="form-control" required>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="mb-3">
                                <label for="nomor" class="form-label">Nomor</label>
                                <input type="text" name="nomor" id="nomor" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="file" class="form-label">File</label>
                        <input type="file" name="file" id="file" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>


    <!-- Modal Edit peraturan -->
    <div class="modal fade" id="editperaturan" tabindex="-1" data-bs-backdrop="static"
        aria-labelledby="editperaturanLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="form-edit-peraturan" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" id="edit-id">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editperaturanLabel">Edit peraturan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit-nama" class="form-label">Nama</label>
                            <input type="text" name="nama" id="edit-nama" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="edit-deskripsi" class="form-label">Deskripsi</label>
                            <input type="text" name="deskripsi" id="edit-deskripsi" class="form-control" required>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="edit-tahun" class="form-label">Tahun</label>
                                    <input type="number" name="tahun" id="edit-tahun" class="form-control" required>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="mb-3">
                                    <label for="edit-nomor" class="form-label">Nomor</label>
                                    <input type="text" name="nomor" id="edit-nomor" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="edit-file" class="form-label">File Baru (Opsional)</label>
                            <input type="file" name="file" id="edit-file" class="form-control mb-2" required>
                            <a href="" id="file-preview" class="mt-2" target="_blank">Lihat File Lama</a>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        const editModal = document.getElementById('editperaturan');
        editModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;

            const id = button.getAttribute('data-id');
            const nama = button.getAttribute('data-nama');
            const deskripsi = button.getAttribute('data-deskripsi');
            const tahun = button.getAttribute('data-tahun');
            const nomor = button.getAttribute('data-nomor');
            const file = button.getAttribute('data-file');

            const form = document.getElementById('form-edit-peraturan');
            form.action = "{{ url('superadmin/peraturan') }}/" + id;

            editModal.querySelector('#edit-id').value = id;
            editModal.querySelector('#edit-nama').value = nama;
            editModal.querySelector('#edit-deskripsi').value = deskripsi;
            editModal.querySelector('#edit-tahun').value = tahun;
            editModal.querySelector('#edit-nomor').value = nomor;
            editModal.querySelector('#file-preview').href = "{{ asset('uploads/peraturan') }}/" + file;
        });
    </script>
@endsection
