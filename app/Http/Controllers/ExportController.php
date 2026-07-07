<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pembayaran;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    public function excel(Request $request)
    {
        $from = $request->query('from');
        $to = $request->query('to');
        $query = Pembayaran::query();
        if($from) $query->whereDate('tgl_bayar','>=',$from);
        if($to) $query->whereDate('tgl_bayar','<=',$to);

        $rows = $query->get()->map(function($p){
            return [
                'tgl'=>$p->tgl_bayar,'siswa'=>$p->siswa->nama,'jumlah'=>$p->jumlah_bayar,'jenis'=>$p->jenis_pembayaran,'status'=>$p->status
            ];
        })->toArray();

        return response()->streamDownload(function() use ($rows){
            $out = fopen('php://output','w');
            fputcsv($out, array_keys($rows[0]??[]));
            foreach($rows as $r) fputcsv($out, $r);
            fclose($out);
        }, 'laporan_pembayaran.csv');
    }

    public function pdf(Request $request)
    {
        $list = Pembayaran::orderByDesc('tgl_bayar')->get();
        $pdf = Pdf::loadView('reports.pembayaran', compact('list'));
        return $pdf->download('laporan_pembayaran.pdf');
    }
}
