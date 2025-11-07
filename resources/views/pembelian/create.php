@extends('layout')
@section('title', 'Tambah Pembelian')

@section('content')
<div class="card">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0">Tambah Pembelian</h4>
    </div>

    <div class="card-body">
        <form id="pembelianForm">
            @csrf

            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" id="tanggal" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Pilih Barang</label>
                <select id="barang_id" class="form-select" required></select>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah (Qty)</label>
                <input type="number" id="qty" class="form-control" min="1" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="/pembelian" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<script>
async function loadBarang(){
  const res = await fetch('/api/barang');
  const data = await res.json();
  barang_id.innerHTML = `<option value="">Pilih Barang...</option>`;
  data.forEach(b=>{
    barang_id.innerHTML += `<option value="${b.id}">${b.nama_barang}</option>`;
  });
}
loadBarang();

pembelianForm.addEventListener('submit', async (e)=>{
  e.preventDefault();
  if(!barang_id.value) return alert("Pilih barang dulu!");

  const res = await fetch('/api/pembelian', {
    method:'POST',
    headers:{
      'Content-Type':'application/json',
      'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value
    },
    body:JSON.stringify({
      tanggal: tanggal.value,
      user_id: 1, 
      details:[{
        barang_id: barang_id.value,
        qty: qty.value
      }]
    })
  });

  if(res.ok){
    window.location.href = '/pembelian';
  } else {
    alert('Gagal menyimpan pembelian!');
  }
});
</script>
@endsection
