<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon as SupportCarbon;
use Illuminate\Support\Facades\Auth;

class AbsensiController extends Controller
{
    public function absensi()
    {
        $absensis = Absensi::with(['siswa'])->get()->orderBy('tanggal','desc');
        return view('admin.absensi.absensi', compact('absensis'));
    }

    public function index()
    {
       
        
        $absensis = Absensi::where('siswa_id', Auth::user()->siswa->id)->orderBy('tanggal','desc')->get();
        
        return view('siswa.absensi.index', compact('absensis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'status' => 'required',
            'keterangan' => 'required_if:status,izin,sakit,libur'
        ]);
        //ambil tanggal hari ini
        $today = Carbon::today();

        // Cek apakah sudah absen hari ini untuk cegah absen ganda
        if (Absensi::where('siswa_id', Auth::user()->siswa->id)
            ->where('tanggal', $today)
            ->exists()) {
            return back()->with('error', 'Kamu sudah absen hari ini!');
        }

        // Cek absensi terakhir
        $lastAbsensi = Absensi::where('siswa_id', Auth::user()->siswa->id)
            ->orderBy('tanggal', 'desc')
            ->first();

        if ($lastAbsensi) {
            $nextDate = Carbon::parse($lastAbsensi->tanggal)->addDay();

            // Isi hari kosong di antara absensi terakhir dan hari ini
            while ($nextDate->lessThan($today)) {
                if (!in_array($nextDate->dayOfWeek, [Carbon::SATURDAY, Carbon::SUNDAY])) {
                    Absensi::create([
                        'siswa_id' => Auth::user()->siswa->id,
                        'tanggal' => $nextDate->toDateString(),
                        'status' => 'Alpha',
                        'keterangan' => 'Tidak melakukan absensi',
                    ]);
                }
                // Lanjut ke hari berikutnya
                $nextDate->addDay();
            }
        }

        // Simpan absensi hari ini
        Absensi::create([
            'siswa_id' => Auth::user()->siswa->id,
            'tanggal' => $today,
            'jam_masuk' => $request->status == 'Hadir' ? now()->format('H:i:s') : null,
            'status' => $request->status,
            'keterangan' => $request->status == 'Hadir' ? null : $request->keterangan,
           
        ]);

        return back()->with('success', 'Absensi berhasil disimpan!');
    }

    public function absenPulang($id){
        $absensi = Absensi::findOrFail($id);
        if ($absensi->status != 'Hadir'){
            return back()->with('error', 'Absen pulang hanya untu siswa yg hadir');
        }
        if ($absensi->jam_pulang !== null) {
            return back()->with('error', 'sudah absen pulang sebelumnya');
        }
        $absensi->update([
            'jam_pulang' => now()->format('H:i:s')
        ]);
        return back()->with('success', 'absen pulang berhasil');
    }

    public function destroy(string $id)
    {
        $absensi = Absensi::findOrFail($id);
        $absensi->delete();
        return back()->with('success', 'Data absensi berhasil dihapus!');
    }
}
