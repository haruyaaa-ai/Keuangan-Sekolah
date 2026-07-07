<div>
    <h3>Terima kasih, pembayaran Anda telah diterima</h3>
    <p>Detail:</p>
    <ul>
        <li>Siswa: {{ $payment->siswa->nama }}</li>
        <li>Jumlah: Rp {{ number_format($payment->jumlah_bayar) }}</li>
        <li>Tanggal: {{ $payment->tgl_bayar }}</li>
    </ul>
</div>
