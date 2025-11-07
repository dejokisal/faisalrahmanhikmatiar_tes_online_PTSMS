@extends('layout')
@section('title', 'Edit User')

@section('content')
<div class="card">
    <div class="card-header bg-warning">
        <h4 class="mb-0">Edit User</h4>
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
                <label class="form-label">Password (kosongkan jika tidak diubah)</label>
                <input type="password" id="password" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="/user" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

<script>
const id = window.location.pathname.split('/').pop();

async function loadData(){
  const res = await fetch(`/api/user/${id}`);
  const data = await res.json();
  name.value = data.name;
  email.value = data.email;
}
loadData();

userForm.addEventListener('submit', async (e)=>{
  e.preventDefault();

  const payload = {
    name: name.value,
    email: email.value
  };
  if(password.value.trim() !== '') payload.password = password.value;

  const res = await fetch(`/api/user/${id}`, {
    method:'PUT',
    headers:{
      'Content-Type':'application/json',
      'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value
    },
    body:JSON.stringify(payload)
  });

  if(res.ok){
    window.location.href='/user';
  }else{
    alert('Gagal update user!');
  }
});
</script>
@endsection
