@extends('layouts.app')
@section('title', 'Data Kegiatan')

@section('konten')
<div class="container-fluid px-4">
    <h1 class="mt-4"><i class="fas fa-calendar-alt me-2"></i> Data Kegiatan</h1>
    <ol class="breadcrumb mb-4"></ol>

    <!-- Alert Sukses -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Tabel Kegiatan -->
    <div class="card shadow-sm mb-4">
        <div class="card-body table-responsive">
            <table id="kegiatanTable" class="table table-bordered table-hover align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th><i class="fas fa-user"></i> Nama Siswa</th>
                        <th><i class="fas fa-users"></i> kelas</th>
                        <th><i class="fas fa-building"></i>Dudi</th>
                        <th><i class="fas fa-calendar-day"></i> Tanggal</th>
                        <th><i class="fas fa-clock"></i> Jam Mulai</th>
                        <th><i class="fas fa-clock"></i> Jam Selesai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kegiatans as $index => $kegiatan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $kegiatan->siswa->user->name ?? '-' }}</td>
                        <td>{{ $kegiatan->siswa->kelas->nama_kelas ?? '-' }}</td>
                        <td>{{ $kegiatan->siswa->dudi->nama_dudi ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($kegiatan->jam_mulai)->format('H:i') }}</td>
                        <td>{{ \Carbon\Carbon::parse($kegiatan->jam_selesai)->format('H:i') }}</td>
                        <td>
                            <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal{{ $kegiatan->id }}">
                                Detail
                            </button>

                        </td>
                    </tr>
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
                                    <p>{{ $kegiatan->catatan_pembimbing ?? '-' }}</p>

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
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada data kegiatan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        $('#kegiatanTable').DataTable({
            pageLength: 10,
            lengthMenu: [5, 10, 20, 50],
            responsive: true,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                zeroRecords: "Tidak ditemukan data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                paginate: {
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            }
        });
    });
</script>
@endsection