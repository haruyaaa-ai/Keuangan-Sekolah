<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Spp;

class SppController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $list = Spp::when($q, fn($qry)=>$qry->where('tahun','like','%'.$q.'%'))
            ->orderByDesc('tahun')->paginate(10)->withQueryString();
        return view('spp.index', ['spps'=>$list]);
    }

    public function create(){ return view('spp.create'); }
    public function store(Request $request){
        $data = $request->validate(['tahun'=>'required|digits:4','nominal'=>'required|numeric']);
        Spp::create($data);
        return redirect()->route('spp.index')->with('success','SPP dibuat');
    }
    public function edit(Spp $spp){ return view('spp.edit', compact('spp')); }
    public function update(Request $request, Spp $spp){
        $data = $request->validate(['tahun'=>'required|digits:4','nominal'=>'required|numeric']);
        $spp->update($data);
        return redirect()->route('spp.index')->with('success','SPP diperbarui');
    }
    public function destroy(Spp $spp){ $spp->delete(); return back()->with('success','SPP dihapus'); }

    public function show(Spp $spp)
    {
        return view('spp.show', compact('spp'));
    }
}
