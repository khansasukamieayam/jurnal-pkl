@extends('layouts.app')
@section('title', 'Manajemen DUDI')

@section('konten')

{{-- Bootstrap Icons (biar tombol makin keren) --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<div class="container-fluid px-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
        <h1 class="fw-bold">
            <i class="bi bi-building-check me-2"></i> Daftar DUDI
        </h1>

         @if (session('error'))
  <div class="alert alert-danger">{{ session('error') }}</div>
@endif
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary shadow-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- TOMBOL TAMBAH --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body d-flex">
            <button class="btn btn-primary shadow-sm px-3"
                data-bs-toggle="modal" data-bs-target="#tambahModal">
                <i class="bi bi-plus-circle me-1"></i> Tambah DUDI
            </button>
        </div>
    </div>

    {{-- TABEL --}}
    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">

            <table id="dudiTable" class="table table-striped table-hover table-bordered align-middle text-center">

                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama DUDI</th>
                        <th>Bidang Usaha</th>
                        <th>Alamat</th>
                        <th>Direktur</th>
                        <th>Pembimbing</th>
                        <th>No Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($dudi as $no => $d)
                    <tr>
                        <td>{{ $no + 1 }}</td>

                        <td class="fw-semibold">
                            <i class="bi bi-building me-1 text-primary"></i>
                            {{ $d->nama_dudi }}
                        </td>

                        <td>{{ $d->bidang_usaha }}</td>
                        <td>{{ $d->alamat }}</td>
                        <td>{{ $d->direktur }}</td>
                        <td>{{ $d->pembimbing }}</td>
                        <td>{{ $d->no_telp }}</td>

                        <td>
                            {{-- EDIT --}}
                            <button class="btn btn-warning btn-sm me-1"
                                data-bs-toggle="modal" data-bs-target="#editModal{{ $d->id }}">
                                <i class="bi bi-pencil-square"></i>
                            </button>

                            {{-- HAPUS --}}
                            <form action="{{ route('admin.dudi.destroy', $d->id) }}"
                                  method="POST"
                                  class="d-inline-block"
                                  onsubmit="return confirm('Yakin ingin menghapus data DUDI ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    {{-- MODAL EDIT --}}
                    <div class="modal fade" id="editModal{{ $d->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form action="{{ route('admin.dudi.update', $d->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="modal-content shadow-lg border-0 rounded-3">
                                    <div class="modal-header bg-warning">
                                        <h5 class="modal-title">
                                            <i class="bi bi-pencil-square me-2"></i> Edit DUDI
                                        </h5>
                                        <button class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label>Nama DUDI</label>
                                            <input type="text" name="nama_dudi" class="form-control"
                                                   value="{{ $d->nama_dudi }}">
                                                  
                                        </div>

                                        <div class="mb-3">
                                            <label>Bidang Usaha</label>
                                            <input type="text" name="bidang_usaha" class="form-control"
                                                   value="{{ $d->bidang_usaha }}" required>
                                        </div>

                                        <div class="mb-3">
                                            <label>Alamat</label>
                                            <input type="text" name="alamat" class="form-control"
                                                   value="{{ $d->alamat }}" required>
                                        </div>

                                        <div class="mb-3">
                                            <label>Direktur</label>
                                            <input type="text" name="direktur" class="form-control"
                                                   value="{{ $d->direktur }}" required>
                                        </div>

                                        <div class="mb-3">
                                            <label>Pembimbing</label>
                                            <input type="text" name="pembimbing" class="form-control"
                                                   value="{{ $d->pembimbing }}" required>
                                        </div>

                                        <div class="mb-3">
                                            <label>No Telepon</label>
                                            <input type="text" name="no_telp" class="form-control"
                                                   value="{{ $d->no_telp }}" required>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button class="btn btn-success">
                                            <i class="bi bi-check-circle me-1"></i> Simpan Perubahan
                                        </button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>

                    @endforeach
                </tbody>

            </table>

        </div>
    </div>
</div>

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.dudi.store') }}" method="POST">
            @csrf

            <div class="modal-content shadow-lg border-0 rounded-3">

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle me-2"></i> Tambah DUDI
                    </h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama DUDI</label>
                        <input type="text" name="nama_dudi" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Bidang Usaha</label>
                        <input type="text" name="bidang_usaha" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Alamat</label>
                        <input type="text" name="alamat" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Direktur</label>
                        <input type="text" name="direktur" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Pembimbing</label>
                        <input type="text" name="pembimbing" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>No Telepon</label>
                        <input type="text" name="no_telp" class="form-control">
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i> Tambah
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>


{{-- TAMPILKAN MODAL TAMBAH JIKA ADA ERROR --}}
@if ($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = new bootstrap.Modal(document.getElementById('tambahModal'));
        modal.show();
    });
</script>
@endif


{{-- DATATABLES --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function () {
        $('#dudiTable').DataTable({
            pageLength: 5,
            lengthChange: false,
            language: {
                search: "Cari:",
                paginate: {
                    previous: "‹",
                    next: "›"
                }
            }
        });
    });
</script>

@endsection
