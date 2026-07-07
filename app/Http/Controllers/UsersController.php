<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $users = User::when($q, fn($qry)=>$qry->where('name','like','%'.$q.'%')->orWhere('email','like','%'.$q.'%'))
            ->paginate(12)->withQueryString();
        return view('users.index', compact('users'));
    }

    public function create(){ return view('users.create'); }

    public function store(Request $request){
        $data = $request->validate(['name'=>'required','email'=>'required|email|unique:users,email','role'=>'required']);
        $data['password'] = Hash::make($request->input('password','password'));
        $user = User::create($data);

        if ($user->role === 'siswa') {
            \App\Models\Siswa::create([
                'user_id' => $user->id,
                'nisn' => null,
                'nis' => null,
                'nama' => $user->name,
                'kelas_id' => null,
                'alamat' => null,
                'no_telp' => null,
            ]);
        }

        return redirect()->route('users.index')->with('success','User dibuat');
    }

    public function edit(User $user){ return view('users.edit', compact('user')); }

    public function update(Request $request, User $user){
        $data = $request->validate(['name'=>'required','email'=>'required|email|unique:users,email,'.$user->id,'role'=>'required']);
        if($request->filled('password')) $data['password'] = Hash::make($request->input('password'));
        $user->update($data);

        if ($user->role === 'siswa' && ! $user->siswa) {
            \App\Models\Siswa::create([
                'user_id' => $user->id,
                'nisn' => null,
                'nis' => null,
                'nama' => $user->name,
                'kelas_id' => null,
                'alamat' => null,
                'no_telp' => null,
            ]);
        }

        return redirect()->route('users.index')->with('success','User diperbarui');
    }

    public function show(User $user){ return view('users.show', compact('user')); }

    public function destroy(User $user){ $user->delete(); return back()->with('success','User dihapus'); }
}
