<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class KegiatanController extends Controller
{
    // 🔹 Untuk Admin: lihat semua data kegiatan siswa
    public function kegiatan()
    {
        $kegiatans = Kegiatan::with('siswa')->latest()->orderBy('tanggal', 'desc')->get();
        return view('admin.kegiatan.kegiatan', compact('kegiatans'));
    }

    // 🔹 Untuk siswa: tampilkan kegiatan miliknya
    public function index()
    {
        $kegiatans = Kegiatan::where('siswa_id', Auth::user()->siswa->id)->latest()->orderBy('tanggal', 'desc')->get();
        return view('siswa.kegiatan.index', compact('kegiatans'));
    }

    // 🔹 Tambah kegiatan (SISWA)
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'kegiatan' => 'required|string',
            'dokumentasi' => 'required|image|max:2048',
        ]);
        //ini aku pake path bukan $gambar
        $path = $request->file('dokumentasi')->store('kegiatan', 'public');

        Kegiatan::create([
            'siswa_id' => Auth::user()->siswa->id,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'kegiatan' => $request->kegiatan,
            'dokumentasi' => $path,
        ]);

        return redirect()->back()->with('success', 'Kegiatan berhasil ditambahkan!');
    }

    // 🔹 Update kegiatan (SISWA)
    public function update(Request $request, string $id)
    {
        $kegiatan = Kegiatan::where('id', $id)
            ->where('siswa_id', Auth::user()->siswa->id)
            ->firstOrFail();

        $request->validate([
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'kegiatan' => 'required|string',
            'dokumentasi' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['tanggal', 'jam_mulai', 'jam_selesai', 'kegiatan']);

        if ($request->hasFile('dokumentasi')) {
            if ($kegiatan->dokumentasi) {
                Storage::disk('public')->delete($kegiatan->dokumentasi);
            }
            $data['dokumentasi'] = $request->file('dokumentasi')->store('kegiatan', 'public');
        }

        $kegiatan->update($data);

        return redirect()->back()->with('success', 'Kegiatan berhasil diperbarui!');
    }

    // 🔹 Hapus kegiatan (SISWA)
    public function destroy(string $id)
    {
        $kegiatan = Kegiatan::where('id', $id)
            ->where('siswa_id', Auth::user()->siswa->id)
            ->firstOrFail();

        if ($kegiatan->dokumentasi) {
            Storage::disk('public')->delete($kegiatan->dokumentasi);
        }

        $kegiatan->delete();

        return redirect()->back()->with('success', 'Kegiatan berhasil dihapus!');
    }

    // 🔹 Update catatan pembimbing (ADMIN / PEMBIMBING saja)
    public function updateCatatan(Request $request, $id)
    {
        $request->validate([
            'catatan_pembimbing' => 'required|string',
        ]);

        $kegiatan = Kegiatan::findOrFail($id);
        $kegiatan->update([
            'catatan_pembimbing' => $request->catatan_pembimbing,
        ]);

        return redirect()->back()->with('success', 'Catatan pembimbing berhasil diperbarui!');
    }
}
