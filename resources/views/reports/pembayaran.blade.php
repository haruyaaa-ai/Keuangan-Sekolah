<html><head><style>body{font-family:Arial,Helvetica,sans-serif}table{width:100%;border-collapse:collapse}th,td{border:1px solid #333;padding:6px}</style></head><body>
<h2>Laporan Pembayaran</h2>
<table><thead><tr><th>Tanggal</th><th>Siswa</th><th>Jumlah</th><th>Jenis</th><th>Status</th></tr></thead><tbody>
@foreach($list as $p)<tr><td>{{ $p->tgl_bayar }}</td><td>{{ $p->siswa->nama }}</td><td>Rp {{ number_format($p->jumlah_bayar) }}</td><td>{{ $p->jenis_pembayaran }}</td><td>{{ $p->status }}</td></tr>@endforeach
</tbody></table>
</body></html>
