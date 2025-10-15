@extends('superadmin.template')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="white-box">
                <h3 class="box-title">Laporan Konservasi</h3>
                <div class="table-responsive">
                    <table id="dataTables" class="table text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Pengirim</th>
                                <th>Jenis Laporan</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($laporan as $w)
                                <tr class="align-middle">
                                    <td>{{ $loop->iteration }}.</td>
                                    <td>{{ $w->user->name }}</td>
                                    <td>{{ $w->jenisKegiatan }}</td>
                                    <td>{{ $w->created_at->format('d-m-Y H:i:s') }}</td>
                                    <td>
                                        <a href="{{ route('superadmin.laporanKonservasi.show', $w->id) }}"
                                            class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>

                                        {{-- <form id="delete-form-{{ $w->id }}"
                                            action="{{ route('superadmin.laporanKonservasi.destroy', $w->id) }}"
                                            method="POST" style="display:inline;">

                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm text-white"
                                                onclick="confirmDelete({{ $w->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form> --}}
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
