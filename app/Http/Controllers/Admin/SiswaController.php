<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Dudi;
use App\Models\Kegiatan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SiswaController extends Controller
{
    public function index()
    {
        // Ambil semua data siswa beserta relasinya
        $siswa = Siswa::with(['user', 'kelas', 'dudi', 'pembimbing'])->get();

        // Data tambahan buat dropdown
        $kelas = Kelas::all();
        $dudi = Dudi::all();
        $pembimbing = User::where('role', 'pembimbing')->get();

        return view('admin.siswa.index', compact('siswa', 'kelas', 'dudi', 'pembimbing'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'nisn' => 'required|unique:siswas,nisn',
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'kelas_id' => 'nullable|exists:kelas,id',
            'dudi_id' => 'nullable|exists:dudis,id',
            'pembimbing_id' => 'required|exists:users,id',
        ]);

        DB::beginTransaction();
        try {
            // buat user baru
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'siswa',
            ]);

            // buat data siswa yang terhubung dengan user
            Siswa::create([
                'user_id' => $user->id,
                'nisn' => $request->nisn,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'kelas_id' => $request->kelas_id,
                'dudi_id' => $request->dudi_id,
                'pembimbing_id' => $request->pembimbing_id,
            ]);

            DB::commit();
            return redirect()->route('admin.siswa.index')->with('success', 'Siswa baru berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Gagal menyimpan: ' . $e->getMessage()]);
        }
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $user = User::findOrFail($siswa->user_id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'nisn' => 'required|unique:siswas,nisn,' . $siswa->id,
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'kelas_id' => 'nullable|exists:kelas,id',
            'dudi_id' => 'nullable|exists:dudis,id',
            'pembimbing_id' => 'required|exists:users,id',
        ]);

        DB::beginTransaction();
        try {
            // update data user
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->filled('password')
                    ? Hash::make($request->password)
                    : $user->password,
            ]);

            // update data siswa
            $siswa->update([
                'nisn' => $request->nisn,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'kelas_id' => $request->kelas_id,
                'dudi_id' => $request->dudi_id,
                'pembimbing_id' => $request->pembimbing_id,
            ]);

            DB::commit();
            return redirect()->route('admin.siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal memperbarui: ' . $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $kegiatans = Kegiatan::where('siswa_id', $siswa->id)->get();
        foreach ($kegiatans as $kegiatan) {
            if ($kegiatan->dokumentasi) {
                Storage::disk('public')->delete($kegiatan->dokumentasi);
            }
        }

         if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }

        DB::beginTransaction();
        try {
            $siswa->user()->delete();
            $siswa->delete();

            DB::commit();
            return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menghapus: ' . $e->getMessage()]);
        }
    }

    public function profile()
{
    // Ambil data siswa yang sedang login
    $siswa = Auth::user()->siswa;
    return view('siswa.profile.index', compact('siswa'));
}

public function updateProfile(Request $request)
{
    //didalam variabel terdapat data siswa dan user yang sedang login
    $siswa = Auth::user()->siswa;
    $user = Auth::user();

    //validasi untuk inputan apdet profile
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'tempat_lahir' => 'required|string',
        'tanggal_lahir' => 'required|date',
        'jenis_kelamin' => 'required|in:Laki,Perempuan',
        'password' => 'nullable|min:4',
        'foto' => 'nullable|image|max:2048',
    ]);

    // Update data di tabel user
    $user->update([
        'name' => $request->name,
        'email' => $request->email,
        'password' => $request->filled('password')
            ? Hash::make($request->password)
            : $user->password,
    ]);

    // Update data di tabel siswa 
    $siswa->update([
        'tempat_lahir' => $request->tempat_lahir,
        'tanggal_lahir' => $request->tanggal_lahir,
        'jenis_kelamin' => $request->jenis_kelamin,
    ]);

    // Update foto kalau ada
    if ($request->hasFile('foto')) {
        if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
            Storage::disk('public')->delete($siswa->foto);
        }
        $path = $request->file('foto')->store('profile', 'public');
        $siswa->update(['foto' => $path]);
    }

    return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
}
}