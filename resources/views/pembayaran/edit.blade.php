@extends('layouts.app')
@section('content')
@if ($errors->any())
    <div class="bg-red-100 dark:bg-red-900/30 border border-red-400 dark:border-red-800 text-red-700 dark:text-red-400 px-4 py-3 rounded-lg mb-4 text-sm">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<h2 class="text-xl mb-4">Edit Pembayaran</h2>
<form method="POST" action="{{ route('pembayaran.update', $pembayaran) }}" enctype="multipart/form-data" class="bg-white p-4 rounded">
    @csrf
    @method('PUT')
    <div class="mb-3"><label>Siswa</label><select name="siswa_id" id="siswa_id" class="w-full p-2 rounded">
        @foreach($siswa as $s)
            <option value="{{ $s->id }}" @selected(old('siswa_id', $pembayaran->siswa_id) == $s->id)>{{ $s->nama }}</option>
        @endforeach
    </select></div>
    <div class="mb-3"><label>Tanggal</label><input type="date" name="tgl_bayar" value="{{ old('tgl_bayar', $pembayaran->tgl_bayar?->format('Y-m-d')) }}" class="w-full p-2 rounded" required></div>
    <div class="mb-3"><label>Jenis</label><select name="jenis_pembayaran" id="jenis_pembayaran" class="w-full p-2 rounded">
        <option value="spp" @selected(old('jenis_pembayaran', $pembayaran->jenis_pembayaran) === 'spp')>SPP</option>
        <option value="lainnya" @selected(old('jenis_pembayaran', $pembayaran->jenis_pembayaran) === 'lainnya')>Lainnya</option>
    </select></div>
    <div id="spp_fields" class="mb-3">
        <label>Pilih SPP</label>
        <select name="spp_id" id="spp_id" class="w-full p-2 rounded">
            <option value="">Pilih SPP</option>
            @foreach($spps as $sp)
                <option value="{{ $sp->id }}" @selected(old('spp_id', $pembayaran->spp_id) == $sp->id)>{{ $sp->tahun }} - Rp {{ number_format($sp->nominal) }}</option>
            @endforeach
        </select>
    </div>
    <div id="lainnya_fields" class="hidden bg-gray-50 p-3 rounded mb-3">
        <label class="block mb-2 font-semibold">Biaya Lainnya</label>
        @foreach($biaya as $index => $item)
            @php
                $attached = $pembayaran->biayaLainnya->firstWhere('id', $item->id);
                $quantity = old('quantities.'.$index, $attached?->pivot->quantity ?? 0);
            @endphp
            <div class="grid grid-cols-3 gap-2 items-center mb-2">
                <div>{{ $item->nama_biaya }} (Rp {{ number_format($item->nominal) }})</div>
                <input type="hidden" name="biaya_lainnya[]" value="{{ $item->id }}" data-bayar="biaya" />
                <input type="number" name="quantities[]" value="{{ $quantity }}" min="0" class="col-span-1 p-2 rounded" placeholder="Qty" data-bayar="quantity" />
            </div>
        @endforeach
    </div>
    <div class="mb-3"><label>Jumlah Bayar</label><input name="jumlah_bayar" value="{{ old('jumlah_bayar', $pembayaran->jumlah_bayar) }}" class="w-full p-2 rounded"></div>
    <div class="mb-3"><label>Status</label><select name="status" class="w-full p-2 rounded"><option value="lunas" @selected(old('status',$pembayaran->status)==='lunas')>Lunas</option><option value="pending" @selected(old('status',$pembayaran->status)==='pending')>Pending</option></select></div>
    <div class="mb-3"><label>Bukti baru (multiple)</label><input type="file" name="bukti[]" multiple accept="image/*" class="w-full"></div>
    @if($pembayaran->bukti)
        <div class="mb-3">
            <h4 class="font-semibold mb-2">Bukti Saat Ini</h4>
            <div class="grid grid-cols-3 gap-2">
                @foreach($pembayaran->bukti as $img)
                    <img src="{{ asset('storage/'.$img) }}" class="w-full h-32 object-cover rounded" alt="Bukti">
                @endforeach
            </div>
        </div>
    @endif
    <button class="bg-green-600 text-white px-3 py-1 rounded">Perbarui</button>
</form>
<script>
    const jenisSelect = document.getElementById('jenis_pembayaran');
    const sppFields = document.getElementById('spp_fields');
    const lainnyaFields = document.getElementById('lainnya_fields');
    const biayaInputs = document.querySelectorAll('[data-bayar="biaya"]');
    const quantityInputs = document.querySelectorAll('[data-bayar="quantity"]');
    
    function toggleFields(){
        const isLainnya = jenisSelect.value === 'lainnya';
        sppFields.classList.toggle('hidden', isLainnya);
        lainnyaFields.classList.toggle('hidden', !isLainnya);
        document.getElementById('spp_id').disabled = isLainnya;
        biayaInputs.forEach(input => input.disabled = !isLainnya);
        quantityInputs.forEach(input => input.disabled = !isLainnya);
    }
    
    jenisSelect.addEventListener('change', toggleFields);
    toggleFields();

    // SPP Synchronization based on Siswa Selection
    const studentSppMap = @json($siswa->pluck('spp_id', 'id'));
    const siswaSelect = document.getElementById('siswa_id');
    const sppSelect = document.getElementById('spp_id');

    function syncSpp() {
        const selectedSiswaId = siswaSelect.value;
        const assignedSppId = studentSppMap[selectedSiswaId];
        if (assignedSppId) {
            sppSelect.value = assignedSppId;
        }
    }

    siswaSelect.addEventListener('change', syncSpp);
</script>
@endsection