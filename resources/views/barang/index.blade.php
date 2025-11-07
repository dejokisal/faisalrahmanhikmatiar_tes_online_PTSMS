@extends('layout')
@section('title', 'Data Barang')

@section('content')
<h3>Data Barang</h3>
<a href="/barang/create" class="btn btn-success mb-3">Tambah Barang</a>

<table class="table table-bordered" id="barangTable">
  <thead>
    <tr>
      <th>Kode</th>
      <th>Nama</th>
      <th>Stok</th>
      <th>Harga</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody></tbody>
</table>

<script>
  async function loadBarang() {
    const res = await fetch('/api/barang');
    const data = await res.json();
    const tbody = document.querySelector('#barangTable tbody');
    tbody.innerHTML = '';
    data.forEach(b => {
      tbody.innerHTML += `
        <tr>
          <td>${b.kode_barang}</td>
          <td>${b.nama_barang}</td>
          <td>${b.stok}</td>
          <td>${b.harga}</td>
          <td>
            <a href="/barang/edit/${b.id}" class="btn btn-warning btn-sm">Edit</a>
            <button onclick="hapus(${b.id})" class="btn btn-danger btn-sm">Hapus</button>
          </td>
        </tr>`;
    });
  }

  async function hapus(id){
    if(confirm('Yakin hapus barang ini?')){
      await fetch(`/api/barang/${id}`, {method:'DELETE'});
      loadBarang();
    }
  }

  loadBarang();
</script>
@endsection
