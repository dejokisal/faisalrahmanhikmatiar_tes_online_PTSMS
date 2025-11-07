@extends('layout')
@section('title', 'Tambah User')

@section('content')
<div class="card">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Tambah User</h4>
    </div>

    <div class="card-body">
        <form id="userForm">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" id="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" id="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" id="password" class="form-control" minlength="4" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="/user" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<script>
userForm.addEventListener('submit', async (e)=>{
  e.preventDefault();
  const res = await fetch('/api/user', {
    method:'POST',
    headers:{
      'Content-Type':'application/json',
      'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value
    },
    body:JSON.stringify({
      name: name.value,
      email: email.value,
      password: password.value
    })
  });

  if(res.ok){
    window.location.href='/user';
  } else {
    alert('Gagal menambah user!');
  }
});
</script>
@endsection
