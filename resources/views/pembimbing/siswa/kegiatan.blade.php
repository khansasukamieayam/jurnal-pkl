@extends('layouts.app')
@section('title', 'Data Kegiatan')

@section('konten')
<div class="container-fluid px-4">

    {{-- Card Informasi Siswa --}}
    <div class="card shadow-sm mb-4 bg-secondary text-white">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Informasi Siswa</h5>

            <p class="mb-1"><strong>Nama:</strong> {{ $siswa->user->name ?? '-' }}</p>
            <p class="mb-1"><strong>Kelas:</strong> {{ $siswa->kelas->nama_kelas ?? '-' }}</p>
            <p class="mb-1"><strong>DUDI:</strong> {{ $siswa->dudi->nama_dudi ?? '-' }}</p>
        </div>
    </div>

    {{-- Alert sukses --}}
    

    {{-- Tabel Kegiatan --}}
    <div class="card shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-bordered align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kegiatans as $index => $kegiatan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $kegiatan->tanggal }}</td>
                        <td>{{ $kegiatan->jam_mulai }}</td>
                        <td>{{ $kegiatan->jam_selesai }}</td>

                        <td>
                            <button class="btn btn-success btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#detailModal{{ $kegiatan->id }}">
                                Detail
                            </button>

                            <button class="btn btn-primary btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#catatanPembimbing{{ $kegiatan->id }}">
                                Catatan
                            </button>
                        </td>
                    </tr>

                    {{-- Modal Detail --}}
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

                                    <p class="mt-3"><strong>Catatan Pembimbing:</strong></p>
                                    <p>{{ $kegiatan->catatan_pembimbing ?? '-' }}</p>

                                    <p class="mt-3"><strong>Dokumentasi:</strong></p>
                                    @if($kegiatan->dokumentasi)
                                    <img src="{{ asset('storage/' . $kegiatan->dokumentasi) }}"
                                        alt="Dokumentasi"
                                        class="img-fluid rounded shadow-sm"
                                        style="max-width: 300px;">
                                    @else
                                    <p>-</p>
                                    @endif
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="catatanPembimbing{{ $kegiatan->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">

                                <div class="modal-header bg-info text-white">
                                    <h5 class="modal-title">Catatan Pembimbing</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <form action="{{ route('pembimbing.siswa.kegiatan.update', $kegiatan->id) }}" method="post">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-body">

                                        <label class="form-label fw-bold">Catatan Pembimbing</label>
                                        <textarea name="catatan_pembimbing" class="form-control" rows="5"
                                            placeholder="Tulis catatan pembimbing di sini...">{{ $kegiatan->catatan_pembimbing }}</textarea>

                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>


        </div>
    </div>
</div>

@empty
<tr>
    <td colspan="5" class="text-center">Belum ada data kegiatan</td>
</tr>
@endforelse
</tbody>
</table>

</div>
</div>

</div>
@endsection