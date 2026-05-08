<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();
        confirmDelete('hapus data', 'apakah anda yakin ingin menghapus?');
        return view('kategori.index', compact('kategori'));
    }
    
    public function store(Request $request)
    {
        $id = $request->id;
        $request->validate([
            'nama_kategori' => 'required|unique:kategoris,nama_kategori,' . $id,
            'deskripsi'      => 'required|max:100|min:10'
        ], [
            'nama_kategori.required' => 'Nama Kategori harus diisi',
            'nama_kategori.unique'   => 'Nama Kategori sudah diisi',
            'deskripsi.required'     => 'Deskripsi Wajib diisi',
            'deskripsi.max'          => 'Deskripsi Maksimal 100 karakter',
            'deskripsi.min'          => 'Deskripsi Manimal 10 karakter',
        ]);
        
        Kategori::updateOrCreate(
            ['id' => $id],
            [
                'nama_kategori' => $request->nama_kategori,
                'slug'          => Str::slug($request->nama_kategori),
                'deskripsi'     => $request->deskripsi,
            ]
        );
        
        return redirect()->route('master-data.kategori.index')->with('success', 'Data Berhasil Disimpan');
    }

    public function destroy(string $id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();
        toast()->success('Data berhasil dihapus');
        return redirect()->route('master-data.kategori.index');
    }
}
