@extends('layouts.app')
@section('title', 'Data Absensi')

@section('konten')
<div class="container-fluid px-4">
    <h1 class="mt-4"><i class="fas fa-calendar-check me-2"></i> Data Absensi</h1>
    <ol class="breadcrumb mb-4"></ol>

    <!-- Alert Sukses -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Tabel Absensi -->
    <div class="card shadow-sm mb-4">
        <div class="card-body table-responsive">
            <table id="absensiTable" class="table table-bordered table-hover align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>

                        <th>
                            <i class="fas fa-user"></i> Nama Siswa
                        </th>

                        <th>
                            <i class="fas fa-users"></i> Kelas
                        </th>

                        <th>
                            <i class="fas fa-building"></i> Dudi
                        </th>

                        <th>
                            <i class="fas fa-calendar-day"></i> Tanggal
                        </th>

                        <th>
                            <i class="fas fa-clock"></i> Jam Masuk
                        </th>

                        <th>
                            <i class="fas fa-clock"></i> Jam Pulang
                        </th>

                        <th>
                            <i class="fas fa-info-circle"></i> Status
                        </th>

                        <th>
                            <i class="fas fa-sticky-note"></i> Keterangan
                        </th>
                    </tr>

                </thead>
                <tbody>
                    @forelse($absensis as $index => $absensi)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $absensi->siswa->user->name ?? '-' }}</td>
                        <td>{{ $absensi->siswa->kelas->nama_kelas ?? '-' }}</td>
                        <td>{{ $absensi->siswa->dudi->nama_dudi ?? '-'}}</td>
                        <td>{{ \Carbon\Carbon::parse($absensi->tanggal)->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($absensi->jam_masuk)->format('H:i') }}</td>
                        <td>{{ \Carbon\Carbon::parse($absensi->jam_pulang)->format('H:i') }}</td>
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
                        <td class="text-start">{{ $absensi->keterangan ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada data absensi</td>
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
        $('#absensiTable').DataTable({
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