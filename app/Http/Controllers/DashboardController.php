<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Dudi;
use App\Models\Kegiatan;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role == 'admin') {
            $totalKelas = Kelas::count();
            $totalDudi = Dudi::count();
            $totalPembimbing = User::where('role', 'pembimbing')->count();
            $totalSiswa = Siswa::count();

            return view('admin.dashboard', compact('user', 'totalKelas', 'totalSiswa', 'totalDudi', 'totalPembimbing'));
        } elseif ($user->role == 'pembimbing') {
            //mengambil total siswa dan dudi yang dibimbing saat pembimbing login
            $totalSiswa = Siswa::where('pembimbing_id', Auth::user()->id)
                ->count();
            //disting untk memfilter data dudi dri siswa yg dibimbing
            $totalDudi = Siswa::where('pembimbing_id', Auth::user()->id)
                ->distinct('dudi_id')
                ->count();
            return view('pembimbing.dashboard', compact('user', 'totalSiswa', 'totalDudi'));
        } elseif ($user->role === 'siswa') {

            
                $totalKegiatan = Kegiatan::where('siswa_id', Auth::user()->siswa->id)->count();
                $totalAbsensi = Absensi::where('siswa_id', Auth::user()->siswa->id)->count();
                return view('siswa.dashboard', compact('user', 'totalKegiatan', 'totalAbsensi'));
            
        } else {
            abort(403, 'role pengguna tidak dikenal.');
        }
    }
}
