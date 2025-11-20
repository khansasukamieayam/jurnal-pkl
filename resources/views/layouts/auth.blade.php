@extends('layouts.app')

@section('title', 'Profil Siswa')

@section('konten')
<div class="container py-5">
    <div class="card mx-auto border-0 shadow-lg rounded-4" style="max-width: 900px;">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center py-3 px-4">
            <h5 class="mb-0"><i class="fas fa-user-circle me-2"></i>Profil Siswa</h5>
            <a href="#" class="btn btn-light btn-sm fw-semibold">
                <i class="fas fa-edit me-1"></i> Edit Profil
            </a>
        </div>

        <div class="card-body p-4 bg-light">
            <div class="row g-4">
                <!-- Foto profil -->
                <div class="col-md-4 text-center">
                    <img src="https://via.placeholder.com/150" alt="Foto Profil" class="rounded-circle shadow-sm mb-3"
                         style="width:150px; height:150px; object-fit:cover;">
                    <h5 class="fw-semibold mb-1">Nama Siswa</h5>
                    <p class="text-muted small mb-3">email@siswa.com</p>
                    <hr>
                    <div class="text-start small text-muted ps-3">
                        <p><strong>NIS:</strong> -</p>
                        <p><strong>DUDI:</strong> -</p>
                        <p><strong>Pembimbing:</strong> -</p>
                    </div>
                </div>

                <!-- Informasi pribadi -->
                <div class="col-md-8">
                    <h6 class="fw-semibold text-primary mb-3">
                        <i class="fas fa-info-circle me-2"></i>Informasi Pribadi
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="small text-muted mb-1">Nama Lengkap</label>
                            <div class="form-control">-</div>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted mb-1">Email</label>
                            <div class="form-control">-</div>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted mb-1">Tempat Lahir</label>
                            <div class="form-control">-</div>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted mb-1">Tanggal Lahir</label>
                            <div class="form-control">-</div>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted mb-1">Jenis Kelamin</label>
                            <div class="form-control">-</div>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted mb-1">DUDI</label>
                            <div class="form-control">-</div>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted mb-1">Pembimbing</label>
                            <div class="form-control">-</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>  
</div>
@endsection
