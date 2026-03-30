<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;
        $query = Kategori::query();
        if (!empty($kode)) {
            $query->where('kode', 'LIKE', '%' . $kode . '%');
        }
        if (!empty($nama)) {
            $query->where('nama', 'LIKE', '%' . $nama . '%');
        }

        $kategoris = $query->latest()->get();

        return view('kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategori.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:kategoris',
            'nama' => 'required'
        ]);

        Kategori::create($request->all());
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function show($id)
    {
        $kategori = Kategori::with('masterItems')->findOrFail($id);
        
        return view('kategori.show', compact('kategori'));
    }

    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('kategori.form', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode' => 'required|unique:kategoris,kode,'.$id,
            'nama' => 'required'
        ]);

        $kategori = Kategori::findOrFail($id);
        $kategori->update($request->all());
        
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy($id)
    {
        Kategori::findOrFail($id)->delete();
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus');
    }

    public function exportPdf($id)
    {
        $kategori = Kategori::with('masterItems')->findOrFail($id);
        $pdf = Pdf::loadView('kategori.pdf', compact('kategori'));
        return $pdf->download('Detail_Kategori_'.$kategori->kode.'.pdf');
    }
}