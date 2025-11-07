@extends('layout')
@section('title', 'Data User')

@section('content')
<h3>Data User</h3>
<a href="/user/create" class="btn btn-success mb-3">Tambah User</a>

<table class="table table-bordered" id="userTable">
  <thead>
    <tr>
      <th>Nama</th>
      <th>Email</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody></tbody>
</table>

<script>
  async function loadUser(){
    const res = await fetch('/api/user');
    const data = await res.json();
    const tbody = document.querySelector('#userTable tbody');
    tbody.innerHTML = '';
    data.forEach(u=>{
      tbody.innerHTML += `
        <tr>
          <td>${u.name}</td>
          <td>${u.email}</td>
          <td><button class="btn btn-danger btn-sm" onclick="hapus(${u.id})">Hapus</button></td>
        </tr>`;
    });
  }

  async function hapus(id){
    if(confirm('Yakin hapus user ini?')){
      await fetch(`/api/user/${id}`, {method:'DELETE'});
      loadUser();
    }
  }

  loadUser();
</script>
@endsection
