@extends('layouts.app')
@section('title', 'Data Siswa')

@section('konten')
<div class="container-fluid px-4">
    <h1 class="mt-4">Data Siswa</h1>

    {{-- Alert Error --}}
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

    {{-- Tombol Tambah --}}
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahModal">+ Tambah Siswa</button>

    {{-- Alert sukses --}}
    
    {{-- Tabel Siswa --}}
    <div class="card mb-4">
        <div class="card-body table-responsive">
            <table class="table table-bordered text-center">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>NISN</th>
                        <th>Jenis Kelamin</th>
                        <th>Tempat Lahir</th>
                        <th>Tanggal Lahir</th>
                        <th>Kelas</th>
                        <th>Dudi</th>
                        <th>Pembimbing</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($siswa as $no => $s)
                    <tr>
                        <td>{{ $no + 1 }}</td>
                        <td>{{ $s->user->name ?? '-' }}</td>
                        <td>{{ $s->user->email ?? '-' }}</td>
                        <td>{{ $s->nisn ?? '-' }}</td>
                        <td>{{ $s->jenis_kelamin ?? '-' }}</td>
                        <td>{{ $s->tempat_lahir ?? '-' }}</td>
                        <td>{{ $s->tanggal_lahir ?? '-' }}</td>
                        <td>{{ $s->kelas->nama_kelas ?? '-' }}</td>
                        <td>{{ $s->dudi->nama_dudi ?? '-' }}</td>
                        <td>{{ $s->pembimbing->name ?? '-' }}</td>

                        <td>
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $s->id }}">Edit</button>

                            <form action="{{ route('admin.siswa.destroy', $s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus siswa ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>

                    {{-- Modal Edit --}}
                    <div class="modal fade" id="editModal{{ $s->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header bg-warning text-dark">
                                    <h5 class="modal-title">Edit Data: {{ $s->user->name }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <form action="{{ route('admin.siswa.update', $s->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label>Nama</label>
                                                <input type="text" name="name"
                                                    class="form-control @error('name') is-invalid @enderror"
                                                    value="{{ old('name', $s->user->name) }}">
                                                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label>Email</label>
                                                <input type="email" name="email"
                                                    class="form-control @error('email') is-invalid @enderror"
                                                    value="{{ old('email', $s->user->email) }}">
                                                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label>Password (Opsional)</label>
                                                <input type="password" name="password" class="form-control">
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label>NISN</label>
                                                <input type="text" name="nisn"
                                                    class="form-control @error('nisn') is-invalid @enderror"
                                                    value="{{ old('nisn', $s->nisn) }}">
                                                @error('nisn') <small class="text-danger">{{ $message }}</small> @enderror
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label>Jenis Kelamin</label>
                                                <select name="jenis_kelamin" class="form-select">
                                                    <option value="Laki" {{ $s->jenis_kelamin == 'Laki' ? 'selected' : '' }}>Laki-laki</option>
                                                    <option value="Perempuan" {{ $s->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label>Tempat Lahir</label>
                                                <input type="text" name="tempat_lahir"
                                                    class="form-control"
                                                    value="{{ old('tempat_lahir', $s->tempat_lahir) }}">
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label>Tanggal Lahir</label>
                                                <input type="date" name="tanggal_lahir"
                                                    class="form-control"
                                                    value="{{ old('tanggal_lahir', $s->tanggal_lahir) }}">
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label>Kelas</label>
                                                <select name="kelas_id" class="form-select">
                                                    <option value="">-- Pilih --</option>
                                                    @foreach($kelas as $k)
                                                    <option value="{{ $k->id }}" {{ $s->kelas_id == $k->id ? 'selected' : '' }}>
                                                        {{ $k->nama_kelas }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label>Dudi</label>
                                                <select name="dudi_id" class="form-select">
                                                    <option value="">-- Pilih --</option>
                                                    @foreach($dudi as $d)
                                                    <option value="{{ $d->id }}" {{ $s->dudi_id == $d->id ? 'selected' : '' }}>
                                                        {{ $d->nama_dudi }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label>Pembimbing</label>
                                                <select name="pembimbing_id" class="form-select">
                                                    @foreach($pembimbing as $p)
                                                    <option value="{{ $p->id }}" {{ $s->pembimbing_id == $p->id ? 'selected' : '' }}>
                                                        {{ $p->name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <button class="btn btn-success">Simpan Perubahan</button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>

                    @empty
                    <tr>
                        <td colspan="11">Belum ada data siswa</td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
</div>

{{-- Modal Tambah Siswa --}}
<div class="modal fade" id="tambahModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Tambah Siswa Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form action="{{ route('admin.siswa.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label>Nama</label>
                            <input type="text" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}">
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Email</label>
                            <input type="email" name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}">
                            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Password</label>
                            <input type="password" name="password"
                                class="form-control @error('password') is-invalid @enderror">
                            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>NISN</label>
                            <input type="text" name="nisn"
                                class="form-control @error('nisn') is-invalid @enderror"
                                value="{{ old('nisn') }}">
                            @error('nisn') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select">
                                <option value="">-- Pilih --</option>
                                <option value="Laki" {{ old('jenis_kelamin') == 'Laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('jenis_kelamin') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Tempat Lahir</label>
                            <input type="text" name="tempat_lahir"
                                class="form-control @error('tempat_lahir') is-invalid @enderror"
                                value="{{ old('tempat_lahir') }}">
                            @error('tempat_lahir') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir"
                                class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                value="{{ old('tanggal_lahir') }}">
                            @error('tanggal_lahir') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Kelas</label>
                            <select name="kelas_id" class="form-select">
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($kelas as $k)
                                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Dudi</label>
                            <select name="dudi_id" class="form-select">
                                <option value="">-- Pilih Dudi --</option>
                                @foreach($dudi as $d)
                                <option value="{{ $d->id }}">{{ $d->nama_dudi }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Pembimbing</label>
                            <select name="pembimbing_id" class="form-select">
                                <option value="">-- Pilih Pembimbing --</option>
                                @foreach($pembimbing as $p)
                                <option value="{{ $p->id }}">{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <button class="btn btn-success">Simpan Siswa</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Auto buka modal jika ada error --}}
@if ($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new bootstrap.Modal(document.getElementById('tambahModal')).show();
    });
</script>
@endif

@endsection
