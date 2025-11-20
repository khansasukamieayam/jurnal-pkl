@extends('layouts.app')
@section('title', 'Data Kegiatan')

@section('konten')
<div class="container-fluid px-4">
    <h1 class="mt-4">Data Kegiatan</h1>
    <ol class="breadcrumb mb-4"></ol>

    {{-- Tombol Tambah --}}
    <div class="card mb-4">
        <div class="card-body d-flex">
            <button class="btn btn-primary me-auto" data-bs-toggle="modal" data-bs-target="#tambahModal">
                <i class="fas fa-plus"></i> Tambah Kegiatan
            </button>
            <a href="{{ route('siswa.dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
        </div>
    </div>

    {{-- Notifikasi sukses --}}
    
    {{-- Notifikasi Error --}}
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Tabel Data Kegiatan --}}
    <div class="card mb-4">
        <div class="card-body table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kegiatans as $index => $kegiatan)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $kegiatan->tanggal }}</td>
                            <td>{{ $kegiatan->jam_mulai }}</td>
                            <td>{{ $kegiatan->jam_selesai }}</td>
                            <td>
                                <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal{{ $kegiatan->id }}">
                                    Detail
                                </button>

                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $kegiatan->id }}">
                                    Edit
                                </button>

                                <form action="{{ route('siswa.kegiatan.destroy', $kegiatan->id) }}" method="POST" class="d-inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus kegiatan ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>

                        {{-- Modal Detail --}}
                        <div class="modal fade" id="detailModal{{ $kegiatan->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header bg-info text-white">
                                        <h5 class="modal-title">Detail Kegiatan</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-start">
                                        <p><strong>Tanggal:</strong> {{ $kegiatan->tanggal }}</p>
                                        <p><strong>Jam Mulai:</strong> {{ $kegiatan->jam_mulai }}</p>
                                        <p><strong>Jam Selesai:</strong> {{ $kegiatan->jam_selesai }}</p>
                                        <hr>
                                        <p><strong>Kegiatan:</strong></p>
                                        <p>{{ $kegiatan->kegiatan ?? '-' }}</p>

                                        <p><strong>Catatan Pembimbing:</strong></p>
                                        <p>{{ $catatan_pembimbing->catatan_pembimbing ?? '-' }}</p>

                                        <p><strong>Dokumentasi:</strong></p>
                                        @if($kegiatan->dokumentasi)
                                            <img src="{{ asset('storage/' . $kegiatan->dokumentasi) }}" width="200">
                                        @else
                                            <p>-</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Modal Edit --}}
                        <div class="modal fade" id="editModal{{ $kegiatan->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <form action="{{ route('siswa.kegiatan.update', $kegiatan->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Kegiatan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">

                                            <div class="mb-3">
                                                <label>Tanggal</label>
                                                <input type="date" name="tanggal"
                                                    class="form-control @error('tanggal') is-invalid @enderror"
                                                    value="{{ $kegiatan->tanggal }}" required>
                                                @error('tanggal')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label>Jam Mulai</label>
                                                <input type="time" name="jam_mulai"
                                                    class="form-control @error('jam_mulai') is-invalid @enderror"
                                                    value="{{ $kegiatan->jam_mulai }}" required>
                                                @error('jam_mulai')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label>Jam Selesai</label>
                                                <input type="time" name="jam_selesai"
                                                    class="form-control @error('jam_selesai') is-invalid @enderror"
                                                    value="{{ $kegiatan->jam_selesai }}" required>
                                                @error('jam_selesai')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label>Kegiatan</label>
                                                <textarea name="kegiatan" class="form-control @error('kegiatan') is-invalid @enderror" rows="5" required>{{ $kegiatan->kegiatan }}</textarea>
                                                @error('kegiatan')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label>Dokumentasi (opsional)</label>
                                                <input type="file" name="dokumentasi"
                                                    class="form-control @error('dokumentasi') is-invalid @enderror"
                                                    accept="image/*">
                                                @error('dokumentasi')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror

                                                @if($kegiatan->dokumentasi)
                                                    <small class="text-muted">File saat ini: {{ $kegiatan->dokumentasi }}</small>
                                                @endif
                                            </div>

                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="5">Belum ada data kegiatan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Tambah Kegiatan --}}
<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('siswa.kegiatan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kegiatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    <div class="mb-3">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal"
                            class="form-control @error('tanggal') is-invalid @enderror"
                            value="{{ old('tanggal') }}" required>
                        @error('tanggal')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label>Jam Mulai</label>
                        <input type="time" name="jam_mulai"
                            class="form-control @error('jam_mulai') is-invalid @enderror"
                            value="{{ old('jam_mulai') }}" required>
                        @error('jam_mulai')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label>Jam Selesai</label>
                        <input type="time" name="jam_selesai"
                            class="form-control @error('jam_selesai') is-invalid @enderror"
                            value="{{ old('jam_selesai') }}" required>
                        @error('jam_selesai')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label>Kegiatan</label>
                        <textarea name="kegiatan" rows="5"
                            class="form-control @error('kegiatan') is-invalid @enderror"
                            required>{{ old('kegiatan') }}</textarea>
                        @error('kegiatan')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label>Dokumentasi (opsional)</label>
                        <input type="file" name="dokumentasi"
                            class="form-control @error('dokumentasi') is-invalid @enderror"
                            accept="image/*">
                        @error('dokumentasi')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah Kegiatan</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Auto-buka modal kalau ada error --}}
@if ($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tambahModal = new bootstrap.Modal(document.getElementById('tambahModal'));
        tambahModal.show();
    });
</script>
@endif

@endsection
