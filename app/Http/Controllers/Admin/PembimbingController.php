<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PembimbingController extends Controller
{
    public function index()
    {
        $pembimbing = User::where('role', 'pembimbing')->get();
        return view('admin.pembimbing.index', compact('pembimbing'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:4',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pembimbing',
        ]);

        return redirect()->route('admin.pembimbing.index')->with('success', 'Data pembimbing berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $pembimbing = User::findOrFail($id);
        return view('admin.pembimbing.edit', compact('pembimbing'));
    }

    public function update(Request $request, $id)
    {
        $pembimbing = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $pembimbing->id,
            'password' => 'nullable|string|min:4',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $pembimbing->update($data);

        return redirect()->route('admin.pembimbing.index')->with('success', 'Data pembimbing berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pembimbing = User::findOrFail($id);

         if ($pembimbing->pembimbingSiswa()->count() > 0) {
            return redirect()->route('admin.pembimbing.index')->with('error', 'Kelas tidak dapat dihapus karena masih memiliki siswa.');
        }
        $pembimbing->delete();

        return redirect()->route('admin.pembimbing.index')->with('success', 'Data pembimbing berhasil dihapus!');
    }

    // 🔹 Lihat daftar siswa
    public function siswa()
    {
        $siswas = Siswa::where('pembimbing_id', Auth::user()->id)->get();
        return view('pembimbing.siswa.index', compact('siswas'));
    }

    // 🔹 Lihat kegiatan siswa
    public function siswaKegiatan($id)
    {
        // Cek apakah siswa milik pembimbing ini
        $cek = Siswa::where('id', $id)->where('pembimbing_id', Auth::user()->id)->first();
        if (!$cek) {
            abort(403, 'Anda tidak memiliki akses untuk melihat kegiatan siswa ini.');
        }

        $siswa = Siswa::with(['user', 'kelas', 'dudi'])->findOrFail($id);

        $kegiatans = Kegiatan::where('siswa_id', $id)
            ->with('siswa.user')
            ->latest()
            ->get();

        return view('pembimbing.siswa.kegiatan', compact('siswa', 'kegiatans'));
    }

    // 🔹 Update catatan pembimbing (1 textarea saja)
    public function siswaKegiatanUpdate(Request $request, $id)
    {
        $request->validate([
            'catatan_pembimbing' => 'required|string',
        ]);

        $kegiatan = Kegiatan::findOrFail($id);

        $kegiatan->update([
            'catatan_pembimbing' => $request->catatan_pembimbing,
        ]);

        return back()->with('success', 'Catatan pembimbing berhasil diperbarui!');
    }

    // 🔹 Lihat absensi siswa
    public function siswaabsensi($id)
    {
        $cek = Siswa::where('id', $id)->where('pembimbing_id', Auth::user()->id)->first();
        if (!$cek) {
            abort(403, 'Anda tidak memiliki akses untuk melihat absensi siswa ini.');
        }

        $siswa = Siswa::with(['user', 'kelas', 'dudi'])->findOrFail($id);

        // Ambil absensi siswa
        $absensis = \App\Models\Absensi::where('siswa_id', $id)
            ->with('siswa.user')
            ->latest()
            ->get();

        return view('pembimbing.siswa.absensi', compact('siswa', 'absensis'));
    }
}
