@extends('backend.v_layouts.app')

@section('content')
<!-- contentAwal -->

@php
    use App\Models\Order;

    $pesananMasuk = Order::whereIn('status', ['Paid', 'Kirim'])->count();
    $pesananSelesai = Order::where('status', 'Selesai')->count();
    $totalPesanan = Order::count();
@endphp

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body border-top">
                <h5 class="card-title">{{ $judul }}</h5>

                <div class="alert alert-success" role="alert">
                    <h4 class="alert-heading">
                        Selamat Datang, {{ Auth::user()->nama }}
                    </h4>

                    Aplikasi Toko Online dengan hak akses yang anda miliki sebagai
                    <b>
                        @if (Auth::user()->role == 1)
                            Super Admin
                        @elseif(Auth::user()->role == 0)
                            Admin
                        @endif
                    </b>
                    ini adalah halaman utama dari aplikasi Web Programming.
                    Studi Kasus Toko Online.
                    <hr>
                    <p class="mb-0">Kuliah..? BSI Aja !!!</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Ringkasan Pesanan -->
<div class="row">

    <!-- Total Pesanan -->
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Pesanan</h5>
                <h2>{{ $totalPesanan }}</h2>
                <p class="card-text">Semua data pesanan customer</p>
            </div>
        </div>
    </div>

    <!-- Pesanan Proses -->
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Pesanan Diproses</h5>
                <h2>{{ $pesananMasuk }}</h2>
                <p class="card-text">Status Paid & Kirim</p>
            </div>
        </div>
    </div>

    <!-- Pesanan Selesai -->
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Pesanan Selesai</h5>
                <h2>{{ $pesananSelesai }}</h2>
                <p class="card-text">Pesanan telah selesai</p>
            </div>
        </div>
    </div>

</div>

<!-- Tombol menuju halaman pesanan -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center">
                <a href="{{ url('/backend/pesanan') }}" class="btn btn-primary btn-lg">
                    <i class="fa fa-shopping-cart"></i> Lihat Data Pesanan
                </a>
            </div>
        </div>
    </div>
</div>

<!-- contentAkhir -->
@endsection