@extends('layouts.app')
@section('title', 'Data Siswa')

@section('konten')
<div class="container-fluid px-4">
    <h1 class="mt-4">Data Siswa</h1>

    {{-- Alert sukses --}}
    

    {{-- Tabel Siswa --}}
    <div class="card mb-4">
        <div class="card-body table-responsive">
            <table class="table table-bordered text-center">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NISN</th>
                        <th>Jenis Kelamin</th>
                        <th>Kelas</th>
                        <th>Dudi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswas as $no => $s)
                    <tr>
                        <td>{{ $no + 1 }}</td>
                        <td>{{ $s->user->name ?? '-' }}</td>
                        <td>{{ $s->nisn ?? '-' }}</td>
                        <td>{{ $s->jenis_kelamin ?? '-' }}</td>
                        <td>{{ $s->kelas->nama_kelas ?? '-' }}</td>
                        <td>{{ $s->dudi->nama_dudi ?? '-' }}</td>
                        <td>
                            <a href="{{ route('pembimbing.siswa.kegiatan', $s->id) }}" class="btn btn-primary btn-sm">
                                Kegiatan
                            </a>
                            <a href="{{ route('pembimbing.siswa.absensi', $s->id) }}" class="btn btn-primary btn-sm">
                                Absensi
                            </a>
                            
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">Tidak ada data siswa.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
