<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'siswa') {
            return redirect()->route('dashboard.siswa');
        }

        if (! in_array($user->role, ['admin','petugas'])) {
            abort(403, 'Unauthorized');
        }

        $totalSiswa = Siswa::count();
        $todayIncome = Pembayaran::whereDate('tgl_bayar', now()->toDateString())->sum('jumlah_bayar');
        $tunggakan = Pembayaran::where('status', 'pending')->count();
        $totalTransactions = Pembayaran::count();

        $monthly = Pembayaran::selectRaw("MONTH(tgl_bayar) as month, SUM(jumlah_bayar) as total")
            ->whereYear('tgl_bayar', now()->year)
            ->groupByRaw('MONTH(tgl_bayar)')
            ->pluck('total', 'month')->toArray();

        $jenis = Pembayaran::selectRaw('jenis_pembayaran, SUM(jumlah_bayar) as total')
            ->groupBy('jenis_pembayaran')
            ->pluck('total', 'jenis_pembayaran')->toArray();

        return view('dashboard.index', compact('totalSiswa', 'todayIncome', 'tunggakan', 'totalTransactions', 'monthly', 'jenis'));
    }

    public function student(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'siswa') {
            abort(403, 'Unauthorized');
        }

        $siswa = $user->siswa;

        if (! $siswa) {
            abort(403, 'Akun siswa belum terdaftar. Silakan hubungi administrator.');
        }

        $payments = $siswa->pembayarans()->with(['spp', 'biayaLainnya'])->latest()->paginate(10);
        $totalPaid = $siswa->pembayarans()->where('status', 'lunas')->sum('jumlah_bayar');
        $pendingCount = $siswa->pembayarans()->where('status', 'pending')->count();

        return view('dashboard.student', compact('siswa', 'payments', 'totalPaid', 'pendingCount'));
    }

    public function showPayment(Pembayaran $pembayaran)
    {
        $user = Auth::user();

        if ($user->role !== 'siswa' || $user->siswa->id !== $pembayaran->siswa_id) {
            abort(403, 'Unauthorized');
        }

        $pembayaran->load(['spp', 'biayaLainnya']);

        return view('dashboard.payment-show', compact('pembayaran'));
    }
}

