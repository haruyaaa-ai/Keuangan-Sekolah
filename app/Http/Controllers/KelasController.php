<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $kelas = Kelas::when($q, fn($qry)=>$qry->where('nama_kelas','like','%'.$q.'%'))
            ->orderBy('nama_kelas')->paginate(10)->withQueryString();
        return view('kelas.index', compact('kelas'));
    }

    public function create()
    {
        return view('kelas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kelas'=>'required|string',
            'kompetensi_keahlian'=>'nullable|string',
        ]);
        Kelas::create($data);
        return redirect()->route('kelas.index')->with('success','Kelas dibuat');
    }

    public function edit(Kelas $kelas)
    {
        return view('kelas.edit', compact('kelas'));
    }

    public function update(Request $request, Kelas $kelas)
    {
        $data = $request->validate([
            'nama_kelas'=>'required|string',
            'kompetensi_keahlian'=>'nullable|string',
        ]);
        $kelas->update($data);
        return redirect()->route('kelas.index')->with('success','Kelas diperbarui');
    }

    public function show(Kelas $kelas)
    {
        return view('kelas.show', compact('kelas'));
    }

    public function destroy(Kelas $kelas)
    {
        $kelas->delete();
        return back()->with('success','Kelas dihapus');
    }
}
