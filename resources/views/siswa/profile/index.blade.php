@extends('layouts.app')

@section('title', 'Profil Siswa')

@section('konten')
<style>
    :root {
        --primary: #1e3a8a;
        --primary-light: #e9efff;
        --accent: #2563eb;
        --text-dark: #1f2937;
        --border-soft: #e5e7eb;
        --bg-light: #ffffff;
    }

    body {
        background: var(--bg-light);
    }

    .card {
        background: #fff;
        border: 1px solid var(--border-soft);
        border-radius: 1.25rem;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
    }

    .profile-header {
        background: var(--primary);
        color: #fff;
        border-top-left-radius: 1.25rem;
        border-top-right-radius: 1.25rem;
    }

    .profile-image {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #fff;
        box-shadow: 0 3px 10px rgba(0,0,0,0.15);
        transition: all 0.3s ease;
    }

    .profile-image:hover {
        transform: scale(1.05);
        border-color: var(--accent);
    }

    .info-box {
        background: var(--primary-light);
        border: 1px solid var(--border-soft);
        color: var(--text-dark);
        border-radius: 10px;
        padding: .65rem 1rem;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .info-box:hover {
        background: #fff;
        border-color: var(--accent);
        box-shadow: 0 0 8px rgba(37,99,235,0.15);
    }

    .btn-edit {
        background: var(--primary);
        color: #fff;
        border: none;
        transition: 0.3s ease;
        border-radius: 50px;
        font-weight: 600;
    }

    .btn-edit:hover {
        background: var(--accent);
        transform: scale(1.04);
        box-shadow: 0 4px 12px rgba(37,99,235,0.3);
    }

    .label-muted {
        font-size: 0.8rem;
        color: #6b7280;
    }

    .section-title {
        color: var(--primary);
        font-weight: 700;
        border-bottom: 2px solid var(--accent);
        display: inline-block;
        padding-bottom: 4px;
        margin-bottom: 1rem;
    }
</style>

<section class="section mt-4">
    {{-- Alert sukses --}}
    @if (session('success'))
        <div id="alert-success"
            class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3 px-4 py-3 small"
            role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>

        <script>
            setTimeout(() => {
                const alert = document.getElementById('alert-success');
                if (alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, 3000);
        </script>
    @endif

    <div class="card border-0 shadow-lg overflow-hidden">
        <div class="card-header border-0 py-4 px-4 profile-header d-flex align-items-center justify-content-between">
            <h4 class="mb-0"><i class="bi bi-person-badge-fill me-2"></i> Profil Siswa</h4>
        </div>

        <div class="card-body px-4 py-5">
            <div class="row g-5">
                {{-- Kiri --}}
                <div class="col-lg-4 text-center">
                    <div class="p-4 bg-white border rounded-4 shadow-sm">
                        @if ($siswa->foto)
                            <img src="{{ asset('storage/' . $siswa->foto) }}" alt="Foto Profil" class="profile-image">
                        @else
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto"
                                style="width:150px;height:150px;background:#e5e7eb;">
                                <i class="bi bi-person-fill fs-1 text-secondary"></i>
                            </div>
                        @endif

                        <h5 class="fw-bold mt-3" style="color: var(--primary);">{{ $siswa->user->name ?? '-' }}</h5>
                        <p class="text-muted small mb-3">{{ $siswa->user->email ?? '-' }}</p>

                        <div class="text-start small ps-3">
                            <p class="mb-1"><i class="bi bi-tag me-1 text-primary"></i><strong>NISN:</strong> {{ $siswa->nisn ?? '-' }}</p>
                            <p class="mb-1"><i class="bi bi-building me-1 text-primary"></i><strong>DUDI:</strong> {{ $siswa->dudi->nama_dudi ?? '-' }}</p>
                            <p><i class="bi bi-mortarboard me-1 text-primary"></i><strong>Kelas:</strong> {{ $siswa->kelas->nama_kelas ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Kanan --}}
                <div class="col-lg-8">
                    <div class="p-4 bg-white border rounded-4 shadow-sm">
                        {{-- Data Diri --}}
                        <h5 class="section-title"><i class="bi bi-person-lines-fill me-2"></i> Data Diri</h5>
                        <div class="row g-3 mb-4">
                            @php
                                $dataDiri = [
                                    'Nama Lengkap' => $siswa->user->name ?? '-',
                                    'Email' => $siswa->user->email ?? '-',
                                    'Tempat Lahir' => $siswa->tempat_lahir ?? '-',
                                    'Tanggal Lahir' => $siswa->tanggal_lahir ? \Carbon\Carbon::parse($siswa->tanggal_lahir)->format('d F Y') : '-',
                                    'Jenis Kelamin' => ucfirst($siswa->jenis_kelamin ?? '-'),
                                ];
                            @endphp
                            @foreach ($dataDiri as $label => $value)
                                <div class="col-md-6">
                                    <label class="label-muted mb-1">{{ $label }}</label>
                                    <div class="info-box">{{ $value }}</div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Education --}}
                        <h5 class="section-title"><i class="bi bi-mortarboard-fill me-2"></i> Education</h5>
                        <div class="row g-3">
                            @php
                                $education = [
                                    'Kelas' => $siswa->kelas->nama_kelas ?? '-',
                                    'DUDI (Tempat Magang)' => $siswa->dudi->nama_dudi ?? '-',
                                    'Pembimbing Sekolah' => $siswa->pembimbing->name ?? '-',
                                    'Email Pembimbing' => $siswa->pembimbing->email ?? '-',
                                    'Pembimbing DUDI' => $siswa->dudi->pembimbing ?? '-',
                                ];
                            @endphp
                            @foreach ($education as $label => $value)
                                <div class="col-md-6">
                                    <label class="label-muted mb-1">{{ $label }}</label>
                                    <div class="info-box">{{ $value }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer text-end py-3 px-4 border-0 bg-white">
            <button class="btn btn-edit px-4" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                <i class="bi bi-pencil-square me-1"></i> Edit Profil
            </button>
        </div>
    </div>
</section>

{{-- Modal Edit Profil --}}
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white border-0 rounded-top-4">
                <h5 class="modal-title" id="editProfileLabel"><i class="bi bi-pencil-square me-2"></i> Edit Informasi Pribadi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('siswa.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-body bg-light">
                    <div class="row g-3">
                        {{-- Nama --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $siswa->user->name) }}">
                            @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $siswa->user->email) }}">
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tempat Lahir --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control @error('tempat_lahir') is-invalid @enderror"
                                value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}">
                            @error('tempat_lahir')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tanggal Lahir --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}">
                            @error('tanggal_lahir')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Jenis Kelamin --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
                                <option value="Laki" {{ $siswa->jenis_kelamin == 'Laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ $siswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('jenis_kelamin')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Password Baru (opsional)</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                placeholder="Kosongkan jika tidak ingin mengubah">
                            @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Foto --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Foto Profil</label>
                            <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror">
                            @error('foto')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-3">
                        <i class="bi bi-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection