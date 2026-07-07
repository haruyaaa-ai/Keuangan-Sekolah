@extends('layouts.app')
@section('content')
<h2 class="text-xl mb-4">Scanner QR Siswa</h2>
<div id="reader" style="width:500px"></div>
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    const html5QrCode = new Html5Qrcode("reader");
    function onScanSuccess(decodedText, decodedResult){
        window.location.href = '/pembayaran/create?nisn=' + encodeURIComponent(decodedText);
        html5QrCode.stop();
    }
    Html5Qrcode.getCameras().then(cameras=>{
        if(cameras && cameras.length) html5QrCode.start(cameras[0].id, {fps:10}, onScanSuccess);
    }).catch(err=>console.error(err));
</script>
@endsection
