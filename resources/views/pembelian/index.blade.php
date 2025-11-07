@extends('layout')
@section('title', 'Data Pembelian')

@section('content')
<h3>Data Pembelian</h3>
<a href="/pembelian/create" class="btn btn-success mb-3">Tambah Pembelian</a>

<table class="table table-bordered" id="pembelianTable">
  <thead>
    <tr>
      <th>ID</th>
      <th>Tanggal</th>
      <th>Total Harga</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody></tbody>
</table>

<script>
  async function loadPembelian(){
    const res = await fetch('/api/pembelian');
    const data = await res.json();
    const tbody = document.querySelector('#pembelianTable tbody');
    tbody.innerHTML = '';
    data.forEach(p=>{
      tbody.innerHTML += `
        <tr>
          <td>${p.id}</td>
          <td>${p.tanggal}</td>
          <td>${p.total_harga}</td>
          <td><button class="btn btn-danger btn-sm" onclick="hapus(${p.id})">Hapus</button></td>
        </tr>`;
    });
  }

  async function hapus(id){
    if(confirm('Yakin hapus pembelian ini?')){
      await fetch(`/api/pembelian/${id}`, {method:'DELETE'});
      loadPembelian();
    }
  }

  loadPembelian();
</script>
@endsection
