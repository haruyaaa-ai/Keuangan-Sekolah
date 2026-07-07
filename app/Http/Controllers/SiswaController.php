<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Spp;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $siswa = Siswa::with('kelas','user','spp')
            ->when($q, fn($qry)=>$qry->where('nama','like','%'.$q.'%')->orWhere('nisn','like','%'.$q.'%'))
            ->paginate(12)->withQueryString();
        return view('siswa.index', compact('siswa'));
    }

    public function create()
    {
        $kelas = Kelas::all();
        $spps = Spp::all();
        return view('siswa.create', compact('kelas', 'spps'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nisn'=>'required|unique:siswa,nisn',
            'nis'=>'required|unique:siswa,nis',
            'nama'=>'required|string',
            'kelas_id'=>'nullable|exists:kelas,id',
            'spp_id'=>'nullable|exists:spp,id',
            'alamat'=>'nullable|string',
            'no_telp'=>'nullable',
            'email'=>'required|email|unique:users,email',
        ]);

        $user = \App\Models\User::create([
            'name'=>$data['nama'],
            'email'=>$data['email'],
            'password' => bcrypt('password'),
            'role' => 'siswa',
        ]);

        Siswa::create([
            'user_id'=>$user->id,
            'nisn'=>$data['nisn'],
            'nis'=>$data['nis'],
            'nama'=>$data['nama'],
            'kelas_id'=>$data['kelas_id'] ?? null,
            'spp_id'=>$data['spp_id'] ?? null,
            'alamat'=>$data['alamat'] ?? null,
            'no_telp'=>$data['no_telp'] ?? null,
        ]);

        return redirect()->route('siswa.index')->with('success','Siswa ditambahkan');
    }

    public function edit(Siswa $siswa)
    {
        $kelas = Kelas::all();
        $spps = Spp::all();
        return view('siswa.edit', compact('siswa','kelas','spps'));
    }

    public function update(Request $request, Siswa $siswa){
        $data = $request->validate([
            'nama'=>'required|string',
            'kelas_id'=>'nullable|exists:kelas,id',
            'spp_id'=>'nullable|exists:spp,id',
            'alamat'=>'nullable|string',
            'no_telp'=>'nullable',
        ]);
        $siswa->update($data);
        $siswa->user->update(['name'=>$data['nama']]);
        return redirect()->route('siswa.index')->with('success','Siswa diperbarui');
    }

    public function show(Siswa $siswa){
        return view('siswa.show', compact('siswa'));
    }

    public function destroy(Siswa $siswa){
        $siswa->user->delete();
        $siswa->delete();
        return back()->with('success','Siswa dihapus');
    }
}
