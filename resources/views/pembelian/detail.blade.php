@extends('layout')
@section('title', 'Detail Pembelian')

@section('content')
<div class="card">
    <div class="card-header bg-dark text-white">
        <h4 class="mb-0">Detail Pembelian</h4>
    </div>
    <div class="card-body">

        <div class="mb-3">
            <strong>ID Pembelian:</strong> <span id="pembelian_id"></span><br>
            <strong>Tanggal:</strong> <span id="tanggal"></span><br>
            <strong>User:</strong> <span id="user"></span><br>
        </div>

        <h5 class="mt-4">Barang Dibeli</h5>
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody id="detailTable"></tbody>
        </table>

        <h5 class="text-end mt-3">
            Total: <span class="fw-bold" id="total"></span>
        </h5>

        <a href="/pembelian" class="btn btn-secondary mt-3">Kembali</a>
    </div>
</div>

<script>
const id = window.location.pathname.split('/').pop();

async function loadData(){
    const res = await fetch(`/api/pembelian/${id}`);
    const data = await res.json();

    pembelian_id.innerText = data.id;
    tanggal.innerText = data.tanggal;
    user.innerText = data.user ? data.user.name : '-';

    let total = 0;
    detailTable.innerHTML = "";
    data.details.forEach((d, i)=>{
        const subtotal = d.qty * d.barang.harga;
        total += subtotal;
        detailTable.innerHTML += `
        <tr>
            <td>${i+1}</td>
            <td>${d.barang.nama_barang}</td>
            <td>${d.qty}</td>
            <td>Rp ${d.barang.harga.toLocaleString()}</td>
            <td>Rp ${subtotal.toLocaleString()}</td>
        </tr>`;
    });

    total.innerText = "Rp " + total.toLocaleString();
}
loadData();
</script>

@endsection
