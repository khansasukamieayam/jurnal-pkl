@extends('layouts.app')
@section('title', 'Data Absensi')

@section('konten')
<div class="container-fluid px-4">
    <div class="container mt-4">

    </div>
    <h1 class="mt-4">Data Absensi</h1>
    <ol class="breadcrumb mb-4"></ol>

    {{-- Tombol Kembali --}}
    <div class="card mb-4">
        <div class="card-body d-flex">
            <a href="{{ route('siswa.dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
        </div>
    </div>

    @if (session('success'))
    <div class="alert alert-success small mx-3">{{ session('success') }}</div>
    @endif
    @if (session('error'))
    <div class="alert alert-danger small mx-3">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
    <div class="alert alert-danger small mx-3">{{ $errors->frst() }}</div>
    @endif

    {{-- Form Absensi --}}
    <div class="card mb-4">
        <div class="card-body table-responsive">
            <form action="{{ route('siswa.absensi.store') }}" method="POST" class="mb-4">
                @csrf
                <div class="row">
                    <div class="col-md-3">
                        <div class="input-group input-group-outline">
                            <select name="status" id="statusSelect" class="form-control">
                                <option value="Hadir">Hadir</option>
                                <option value="Izin">Izin</option>
                                <option value="Sakit">Sakit</option>
                                <option value="Libur">Libur</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="input-group input-group-outline">
                            <input type="text" name="keterangan" id="keteranganInput" class="form-control"
                                placeholder="Keterangan (izin/sakit/libur)" disabled>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-primary btn-sm">Masuk</button>
                    </div>
                </div>
            </form>

            {{-- Tabel Absensi --}}
            <table class="table table-bordered text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($absensis as $index => $absensi)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $absensi->tanggal }}</td>
                        <td>{{ $absensi->jam_masuk }}</td>
                        <td>{{ $absensi->jam_pulang ?? '-' }}</td>
                        <td>
                            @if(strtolower($absensi->status) == 'hadir')
                            <span class="badge bg-success">{{ $absensi->status }}</span>
                            @elseif(strtolower($absensi->status) == 'sakit')
                            <span class="badge bg-warning text-dark">{{ $absensi->status }}</span>
                            @elseif(strtolower($absensi->status) == 'izin')
                            <span class="badge bg-info text-dark">{{ $absensi->status }}</span>
                            @else
                            <span class="badge bg-secondary">{{ $absensi->status }}</span>
                            @endif
                        </td>
                        <td>{{ $absensi->keterangan ?? '-' }}</td>
                        <td>
                            @if(strtolower($absensi->status) == 'hadir' && $absensi->jam_pulang == null)
                            <a href="{{ route('siswa.absensi.pulang', $absensi->id) }}" class="btn btn-success btn-sm">
                                Pulang
                            </a>
                            @else
                            <span class="badge bg-secondary">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
    const statusSelect = document.getElementById('statusSelect');
    const ketInput = document.getElementById('keteranganInput');

    function toggleKeterangan() {
        const value = statusSelect.value.toLowerCase();

        if (value === 'izin' || value === 'sakit' || value === 'libur') {
            ketInput.disabled = false;
            ketInput.placeholder = 'Tuliskan alasan ' + value;
        } else {
            ketInput.value = '';
            ketInput.disabled = true;
            ketInput.placeholder = 'Keterangan (izin/sakit/libur)';
        }
    }

    statusSelect.addEventListener('change', toggleKeterangan);

    // panggil saat awal load
    toggleKeterangan();
});

</script>
@endpush