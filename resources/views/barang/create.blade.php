@extends('layout')
@section('title', 'Tambah Barang')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Tambah Barang</h4>
    </div>
    <div class="card-body">
        <form id="barangForm">
            @csrf
            <div class="mb-3">
                <label class="form-label">Kode Barang</label>
                <input type="text" id="kode_barang" name="kode_barang" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" id="nama_barang" name="nama_barang" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" id="stok" name="stok" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" id="harga" name="harga" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="/barang" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<script>
document.getElementById('barangForm').addEventListener('submit', async (e) => {
    e.preventDefault();

    const res = await fetch('/api/barang', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value
        },
        body: JSON.stringify({
            kode_barang: kode_barang.value,
            nama_barang: nama_barang.value,
            stok: stok.value,
            harga: harga.value
        })
    });

    if (res.ok) {
        window.location.href = '/barang';
    } else {
        alert('Gagal menyimpan data!');
    }
});
</script>
@endsection
