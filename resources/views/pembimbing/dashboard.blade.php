@extends('layouts.app')
@section('title', 'Dashboard')
@section('konten')
<div class="container-fluid px-4">
    <h1 class="mt-4">Dashboard Pembimbing</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>
    <div class="row">

        <!-- Total Kegiatan -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4 shadow">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <span><i class="fas fa-tasks me-2"></i> Total Siswa</span>
                    <h4 class="mb-0">{{ $totalSiswa }}</h4>
                    <i class="fas fa-list-check fa-lg"></i>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="{{ route('admin.kegiatan') }}">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        <!-- Total Absensi -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4 shadow">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <span><i class="fas fa-clipboard-check me-2"></i> Total Dudi</span>
                    <h4 class="mb-0">{{ $totalDudi }}</h4>
                    <i class="fas fa-user-check fa-lg"></i>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="{{ route('admin.absensi') }}">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
