@extends('layouts.app')
@section('title', 'Data Absensi')

@section('konten')
<div class="container-fluid px-4">
     <div class="card shadow-sm mb-4 bg-secondary text-white">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Informasi Siswa</h5>

            <p class="mb-1"><strong>Nama:</strong> {{ $siswa->user->name ?? '-' }}</p>
            <p class="mb-1"><strong>Kelas:</strong> {{ $siswa->kelas->nama_kelas ?? '-' }}</p>
            <p class="mb-1"><strong>DUDI:</strong> {{ $siswa->dudi->nama_dudi ?? '-' }}</p>
        </div>
    </div>

    {{-- Alert sukses --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Tabel Absensi --}}
    <div class="card mb-4">
        <div class="card-body table-responsive">
            <table class="table table-bordered text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                       
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($absensis as $index => $absensi)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                           
                            <td>{{ $absensi->tanggal }}</td>
                            <td>{{ $absensi->jam_masuk ?? '-'}}</td>
                            <td>{{ $absensi->jam_pulang ?? '-'}}</td>
                            <td>
                                @if($absensi->status == 'Hadir')
                                    <span class="badge bg-success">{{ $absensi->status }}</span>
                                @elseif($absensi->status == 'Sakit')
                                    <span class="badge bg-warning text-dark">{{ $absensi->status }}</span>
                                @elseif($absensi->status == 'Izin')
                                    <span class="badge bg-info text-dark">{{ $absensi->status }}</span>
                                @else
                                    <span class="badge bg-danger">{{ $absensi->status }}</span>
                                @endif
                            </td>
                            <td>{{ $absensi->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Belum ada data absensi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
