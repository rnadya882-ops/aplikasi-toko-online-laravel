@extends('layouts.app')

@section('content')

<div class="container py-4">

    <h2 class="mb-4">Dashboard Admin</h2>

    <div class="row mb-4">

        <div class="col-md-3">
            <div class="card bg-primary text-white p-3">
                <h6>Total Produk</h6>
                <h2>{{ $totalProduk }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white p-3">
                <h6>Total Kategori</h6>
                <h2>{{ $totalKategori }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-white p-3">
                <h6>Total Stok</h6>
                <h2>{{ $totalStok }}</h2>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-purple text-white p-3"
                 style="background-color: purple">
                <h6>Nilai Inventaris</h6>
                <h4>Rp {{ number_format($nilaiInventaris, 0, ',', '.') }}</h4>
            </div>
        </div>

    </div>

    <h4>5 Produk Terbaru</h4>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">

            <thead class="table-info">
                <tr>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($produkTerbaru as $produk)
                    <tr>
                        <td>{{ $produk->nama_produk }}</td>
                        <td>{{ $produk->kategori->nama ?? '-' }}</td>
                        <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                        <td>{{ $produk->stok }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            Belum ada data produk
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection