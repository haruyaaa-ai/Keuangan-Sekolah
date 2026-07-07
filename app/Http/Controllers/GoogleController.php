<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();
        $email = $googleUser->getEmail();
        $name = $googleUser->getName() ?? $googleUser->getNickname() ?? 'Google User';
        $avatar = $googleUser->getAvatar();

        $user = User::where('email', $email)->first();

        if ($user) {
            $user->update([
                'google_id' => $user->google_id ?? $googleUser->getId(),
                'avatar' => $avatar ?? $user->avatar,
            ]);
        } else {
            $role = 'siswa';
            if (Str::endsWith($email, '@admin.sekolah.id')) {
                $role = 'admin';
            } elseif (Str::endsWith($email, '@petugas.sekolah.id')) {
                $role = 'petugas';
            }

            $user = User::create([
                'name' => $name,
                'email' => $email,
                'google_id' => $googleUser->getId(),
                'avatar' => $avatar,
                'password' => bcrypt(Str::random(16)),
                'role' => $role,
            ]);
        }

        if ($user->role === 'siswa' && !$user->siswa) {
            Siswa::create([
                'user_id' => $user->id,
                'nisn' => $this->generateUniqueNisn(),
                'nis' => $this->generateUniqueNis(),
                'nama' => $user->name,
                'kelas_id' => null,
                'alamat' => null,
                'no_telp' => null,
            ]);
        }

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    private function generateUniqueNisn(): string
    {
        do {
            $nisn = (string) mt_rand(1000000000, 9999999999);
        } while (Siswa::where('nisn', $nisn)->exists());

        return $nisn;
    }

    private function generateUniqueNis(): string
    {
        do {
            $nis = (string) mt_rand(10000000, 99999999);
        } while (Siswa::where('nis', $nis)->exists());

        return $nis;
    }
}
