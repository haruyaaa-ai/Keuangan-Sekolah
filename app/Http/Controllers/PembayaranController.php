<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembayaran;
use App\Models\Siswa;
use App\Models\BiayaLainnya;
use App\Models\Spp;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $list = Pembayaran::with('siswa.user','petugas')
            ->when($q, fn($qry)=>$qry->whereHas('siswa', fn($s)=>$s->where('nama','like','%'.$q.'%')))
            ->orderByDesc('tgl_bayar')->paginate(12)->withQueryString();
        return view('pembayaran.index', compact('list'));
    }

    public function create()
    {
        $siswa = Siswa::with('spp')->get();
        $biaya = BiayaLainnya::all();
        $spps = Spp::all();
        return view('pembayaran.create', compact('siswa','biaya','spps'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'siswa_id'=>'required|exists:siswa,id',
            'tgl_bayar'=>'required|date',
            'jenis_pembayaran'=>'required|in:spp,lainnya',
            'spp_id'=>'required_if:jenis_pembayaran,spp|nullable|exists:spp,id',
            'jumlah_bayar'=>'nullable|numeric|min:0',
            'biaya_lainnya'=>'required_if:jenis_pembayaran,lainnya|array',
            'biaya_lainnya.*'=>'exists:biaya_lainnya,id',
            'quantities'=>'required_if:jenis_pembayaran,lainnya|array',
            'quantities.*'=>'integer|min:0',
            'bukti.*'=>'image|max:2048',
        ]);

        if ($data['jenis_pembayaran'] === 'spp') {
            $spp = Spp::findOrFail($data['spp_id']);
            $amount = $spp->nominal;
        } else {
            $total = 0;
            foreach ($data['biaya_lainnya'] ?? [] as $index => $biayaId) {
                $qty = $data['quantities'][$index] ?? 0;
                $biaya = BiayaLainnya::find($biayaId);
                if (!$biaya || $qty <= 0) {
                    continue;
                }
                $total += $biaya->nominal * $qty;
            }
            $amount = $total > 0 ? $total : ($data['jumlah_bayar'] ?? 0);
        }

        $paymentData = [
            'petugas_id'=>auth()->id(),
            'siswa_id'=>$data['siswa_id'],
            'tgl_bayar'=>$data['tgl_bayar'],
            'jenis_pembayaran'=>$data['jenis_pembayaran'],
            'spp_id'=>$data['spp_id'] ?? null,
            'jumlah_bayar'=>$amount,
            'status'=>$amount > 0 ? 'lunas' : 'pending',
        ];

        $files = [];
        if($request->hasFile('bukti')){
            foreach($request->file('bukti') as $file){
                $path = $file->store('bukti_pembayaran','public');
                $files[] = $path;
            }
            $paymentData['bukti'] = $files;
        }

        $payment = Pembayaran::create($paymentData);

        if ($data['jenis_pembayaran'] === 'lainnya' && !empty($data['biaya_lainnya'])) {
            $total = 0;
            foreach ($data['biaya_lainnya'] as $index => $biayaId) {
                $qty = $data['quantities'][$index] ?? 0;
                $biaya = BiayaLainnya::find($biayaId);
                if (!$biaya || $qty <= 0) {
                    continue;
                }
                $subtotal = $biaya->nominal * $qty;
                $payment->biayaLainnya()->attach($biayaId, ['quantity'=>$qty, 'subtotal'=>$subtotal]);
                $total += $subtotal;
            }
            $payment->update(['jumlah_bayar'=>$total]);
        }

        try{
            Mail::to($payment->siswa->user->email)->send(new \App\Mail\PaymentReceived($payment));
        }catch(\Exception $e){
            logger('mail.error',['err'=>$e->getMessage()]);
        }

        try{
            (new \App\Services\WhatsAppService())->send($payment->siswa->no_telp ?? $payment->siswa->user->email, 'Pembayaran Anda telah diterima.');
        }catch(\Exception $e){ logger('whatsapp.error',['err'=>$e->getMessage()]); }

        return redirect()->route('pembayaran.index')->with('success','Pembayaran dicatat');
    }

    public function edit(Pembayaran $pembayaran)
    {
        $siswa = Siswa::with('spp')->get();
        $biaya = BiayaLainnya::all();
        $spps = Spp::all();
        return view('pembayaran.edit', compact('pembayaran','siswa','biaya','spps'));
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $data = $request->validate([
            'siswa_id'=>'required|exists:siswa,id',
            'tgl_bayar'=>'required|date',
            'jenis_pembayaran'=>'required|in:spp,lainnya',
            'spp_id'=>'required_if:jenis_pembayaran,spp|nullable|exists:spp,id',
            'jumlah_bayar'=>'nullable|numeric|min:0',
            'status'=>'required|in:lunas,pending',
            'biaya_lainnya'=>'required_if:jenis_pembayaran,lainnya|array',
            'biaya_lainnya.*'=>'exists:biaya_lainnya,id',
            'quantities'=>'required_if:jenis_pembayaran,lainnya|array',
            'quantities.*'=>'integer|min:0',
            'bukti.*'=>'image|max:2048',
        ]);

        if ($data['jenis_pembayaran'] === 'spp') {
            $amount = Spp::findOrFail($data['spp_id'])->nominal;
        } else {
            $total = 0;
            foreach ($data['biaya_lainnya'] ?? [] as $index => $biayaId) {
                $qty = $data['quantities'][$index] ?? 0;
                $biaya = BiayaLainnya::find($biayaId);
                if (!$biaya || $qty <= 0) {
                    continue;
                }
                $total += $biaya->nominal * $qty;
            }
            $amount = $total > 0 ? $total : ($data['jumlah_bayar'] ?? $pembayaran->jumlah_bayar);
        }

        $update = [
            'siswa_id'=>$data['siswa_id'],
            'tgl_bayar'=>$data['tgl_bayar'],
            'jenis_pembayaran'=>$data['jenis_pembayaran'],
            'spp_id'=>$data['spp_id'] ?? null,
            'jumlah_bayar'=>$amount,
            'status'=>$data['status'],
        ];

        if($request->hasFile('bukti')){
            $files = $pembayaran->bukti ?? [];
            foreach($request->file('bukti') as $file){
                $files[] = $file->store('bukti_pembayaran','public');
            }
            $update['bukti'] = $files;
        }

        $pembayaran->update($update);

        if ($data['jenis_pembayaran'] === 'lainnya') {
            $pembayaran->biayaLainnya()->detach();
            $total = 0;
            foreach ($data['biaya_lainnya'] ?? [] as $index => $biayaId) {
                $qty = $data['quantities'][$index] ?? 1;
                $biaya = BiayaLainnya::find($biayaId);
                if (!$biaya) continue;
                $subtotal = $biaya->nominal * $qty;
                $pembayaran->biayaLainnya()->attach($biayaId, ['quantity'=>$qty, 'subtotal'=>$subtotal]);
                $total += $subtotal;
            }
            $pembayaran->update(['jumlah_bayar'=>$total]);
        }

        return redirect()->route('pembayaran.index')->with('success','Pembayaran diperbarui');
    }

    public function show(Pembayaran $pembayaran){ return view('pembayaran.show', compact('pembayaran')); }

    public function destroy(Pembayaran $pembayaran){ $pembayaran->delete(); return back()->with('success','Pembayaran dihapus'); }
}
