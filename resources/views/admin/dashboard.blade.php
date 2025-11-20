@extends('layouts.app')
@section('title', 'Dashboard')
@section('konten')
<div class="container-fluid px-4">
    <h1 class="mt-4">Dashboard Admin</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>
    <div class="row">

        <!-- Total Kelas -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4 shadow">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <span><i class="fas fa-chalkboard me-2"></i> Total Kelas</span>
                    <h4 class="mb-0">{{ $totalKelas }}</h4>
                    <i class="fas fa-school fa-lg"></i>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="{{ url('/admin/kelas') }}">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        <!-- Total Dudi -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-white mb-4 shadow">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <span><i class="fas fa-industry me-2"></i> Total Dudi</span>
                    <h4 class="mb-0">{{ $totalDudi }}</h4>
                    <i class="fas fa-briefcase fa-lg"></i>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="{{ url('/admin/dudi') }}">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        <!-- Total Pembimbing -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4 shadow">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <span><i class="fas fa-user-tie me-2"></i> Total Pembimbing</span>
                    <h4 class="mb-0">{{ $totalPembimbing }}</h4>
                    <i class="fas fa-users fa-lg"></i>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="{{ url('/admin/pembimbing') }}">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>

        <!-- Total Siswa -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-danger text-white mb-4 shadow">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <span><i class="fas fa-user-graduate me-2"></i> Total Siswa</span>
                    <h4 class="mb-0">{{ $totalSiswa }}</h4>
                    <i class="fas fa-users fa-lg"></i>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="{{ url('/admin/siswa') }}">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
