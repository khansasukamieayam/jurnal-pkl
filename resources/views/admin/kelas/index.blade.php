@extends('layouts.app')
@section('title', 'Data Kelas')

@section('konten')

{{-- Bootstrap Icons --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<div class="container-fluid px-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
        <h1 class="fw-bold">
            <i class="bi bi-collection me-2"></i> Data Kelas
        </h1>
        @if (session('success'))
  <div class="alert">{{ session('success') }}</div>
@endif

@if (session('error'))
  <div class="alert alert-danger small mx-3">{{ session('error') }}</div>
@endif
        <button class="btn btn-primary shadow-sm px-3"
                data-bs-toggle="modal"
                data-bs-target="#tambahModal">
            <i class="bi bi-plus-circle me-1"></i> Tambah Kelas
        </button>
    </div>

    {{-- CARD TABLE --}}
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body">

            <table id="kelasTable" class="table table-hover table-striped table-bordered align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">#</th>
                        <th>Nama Kelas</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($kelas as $no => $k)
                        <tr>
                            <td>{{ $no + 1 }}</td>

                            <td class="fw-semibold">
                                <i class="bi bi-door-open me-1 text-primary"></i>
                                {{ $k->nama_kelas }}
                            </td>

                            <td>
                                {{-- BTN EDIT --}}
                                <button class="btn btn-warning btn-sm me-1 px-2"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editModal{{ $k->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                {{-- BTN DELETE --}}
                                <form action="{{ route('admin.kelas.destroy', $k->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">

                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm px-2">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        {{-- MODAL EDIT --}}
                        <div class="modal fade" id="editModal{{ $k->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content border-0 shadow-lg rounded-3">
                                    
                                    <div class="modal-header bg-warning">
                                        <h5 class="modal-title">
                                            <i class="bi bi-pencil-square me-2"></i> Edit Kelas
                                        </h5>
                                        <button class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <form action="{{ route('admin.kelas.update', $k->id) }}"
                                              method="POST">

                                            @csrf
                                            @method('PUT')

                                            <div class="mb-3">
                                                <label class="fw-semibold">Nama Kelas</label>
                                                <input type="text" name="nama_kelas"
                                                       value="{{ $k->nama_kelas }}"
                                                       class="form-control">

                                                @error('nama_kelas')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <button class="btn btn-success">
                                                <i class="bi bi-check-circle me-1"></i> Simpan
                                            </button>

                                        </form>
                                    </div>
                                </div>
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
        <div class="modal-content border-0 shadow-lg rounded-3">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-plus-circle me-2"></i> Tambah Kelas Baru
                </h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form action="{{ route('admin.kelas.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="fw-semibold">Nama Kelas</label>
                        <input type="text" name="nama_kelas" class="form-control">
                        @error('nama_kelas')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <button class="btn btn-success">
                        <i class="bi bi-check-circle me-1"></i> Simpan
                    </button>

                </form>
            </div>

        </div>
    </div>
</div>

{{-- DATATABLES --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function () {
        $('#kelasTable').DataTable({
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
