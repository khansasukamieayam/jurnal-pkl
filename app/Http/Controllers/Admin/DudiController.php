<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dudi;

class DudiController extends Controller
{
    
    public function index()
    {
        $dudi = Dudi::all();
        return view('admin.dudi.index', compact('dudi'));
    }

   
    public function create()
    {
        return view('admin.dudi.create');
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'nama_dudi' => 'required|string|max:150|unique:dudis,nama_dudi',
            'bidang_usaha' => 'required|string|max:150',
            'alamat' => 'required|string|max:255',
            'direktur' => 'required|string|max:100',
            'pembimbing' => 'required|string|max:100',
            'no_telp' => 'required|string|max:20',
        ]);

        Dudi::create([
            'nama_dudi' => $request->nama_dudi,
            'bidang_usaha' => $request->bidang_usaha,
            'alamat' => $request->alamat,
            'direktur' => $request->direktur,
            'pembimbing' => $request->pembimbing,
            'no_telp' => $request->no_telp,
        ]);

        return redirect()->route('admin.dudi.index')->with('success', 'Data DUDI berhasil ditambahkan!');
    }

    
    public function edit($id)
    {
        $dudi = Dudi::findOrFail($id);
        return view('admin.dudi.edit', compact('dudi'));
    }

    
    public function update(Request $request, $id)
    {
        $dudi = Dudi::findOrFail($id);
        $request->validate([
            'nama_dudi' => 'required|string|unique:dudis,nama_dudi,' .$id,
            'bidang_usaha' => 'required|string|max:150',
            'alamat' => 'required|string|max:255',
            'direktur' => 'required|string|max:100',
            'pembimbing' => 'required|string|max:100',
            'no_telp' => 'required|string|max:20',
        ]);

        
        $dudi->update([
            'nama_dudi' => $request->nama_dudi,
            'bidang_usaha' => $request->bidang_usaha,
            'alamat' => $request->alamat,
            'direktur' => $request->direktur,
            'pembimbing' => $request->pembimbing,
            'no_telp' => $request->no_telp,
        ]);

        return redirect()->route('admin.dudi.index')->with('success', 'Data DUDI berhasil diperbarui!');
    }

    
    public function destroy($id)
    {
        $dudi = Dudi::findOrFail($id);
         if ($dudi->siswa()->count() > 0) {
            return redirect()->route('admin.dudi.index')->with('error', 'dudi tidak dapat dihapus karena masih memiliki siswa.');
        }
        $dudi->delete();

        return redirect()->route('admin.dudi.index')->with('success', 'Data DUDI berhasil dihapus!');
    }
}
