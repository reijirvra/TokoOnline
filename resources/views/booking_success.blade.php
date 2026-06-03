@extends('v_layouts.app')

@section('content')
<div class="col-md-12">
    <div class="order-summary clearfix">

        <div class="section-title">
            <p>PEMBAYARAN BERHASIL</p>
            <h3 class="title">Bukti Pembayaran</h3>
        </div>

        {{-- Status Pembayaran --}}
        <div class="alert alert-success text-center">
            <h3><i class="fa fa-check-circle"></i> PEMBAYARAN BERHASIL</h3>
            <h4>Status Pembayaran: <strong>LUNAS</strong></h4>
            <p>Terima kasih, booking Anda telah berhasil diproses.</p>
        </div>

        {{-- Informasi Invoice --}}
        <div class="alert alert-info">
            <strong>No. Invoice:</strong>
            {{ session('invoice', 'INV-' . date('YmdHis')) }}<br>

            <strong>Tanggal Pembayaran:</strong>
            {{ session('tanggal_pembayaran', now()->format('d F Y H:i')) }} WIB
        </div>

        {{-- DETAIL BOOKING --}}
        <h4><strong>Detail Booking</strong></h4>
        <table class="shopping-cart-table table table-bordered">
            <tr>
                <th width="35%">Jasa Makeup</th>
                <td>{{ session('jasa_makeup', 'Paket Makeup') }}</td>
            </tr>
        </table>

        {{-- DATA CUSTOMER --}}
        <h4><strong>Data Customer</strong></h4>
        <table class="shopping-cart-table table table-bordered">
            <tr>
                <th width="35%">Nama Lengkap</th>
                <td>{{ session('nama_customer') }}</td>
            </tr>
            <tr>
                <th>No. WhatsApp</th>
                <td>{{ session('no_wa') }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ session('email', '-') }}</td>
            </tr>
            <tr>
                <th>Alamat Lengkap</th>
                <td>
                    {{ session('alamat_lengkap') }},<br>
                    Kel. {{ session('kelurahan') }},
                    Kec. {{ session('kecamatan') }},<br>
                    {{ session('kota') }},
                    {{ session('provinsi') }}
                    {{ session('kode_pos') }}
                </td>
            </tr>
            @if(session('google_maps'))
            <tr>
                <th>Google Maps</th>
                <td>
                    <a href="{{ session('google_maps') }}" target="_blank">
                        Lihat Lokasi
                    </a>
                </td>
            </tr>
            @endif
        </table>

        {{-- DETAIL PEMBAYARAN --}}
        <h4><strong>Detail Pembayaran</strong></h4>
        <table class="shopping-cart-table table table-bordered">
            <tr>
                <th width="35%">Metode Pembayaran</th>
                <td>{{ session('metode_pembayaran') }}</td>
            </tr>

            @if(session('metode_pembayaran') == 'Transfer Bank')
            <tr>
                <th>Bank</th>
                <td>{{ session('nama_bank') }}</td>
            </tr>
            @endif

            @if(session('metode_pembayaran') == 'E-Wallet')
            <tr>
                <th>E-Wallet</th>
                <td>{{ session('jenis_ewallet') }}</td>
            </tr>
            @endif

            <tr>
                <th>Total Pembayaran</th>
                <td>
                    <strong class="primary-color">
                        Rp. {{ number_format(session('total_pembayaran', 300000), 0, ',', '.') }}
                    </strong>
                </td>
            </tr>
            <tr>
                <th>Jumlah Dibayar</th>
                <td>
                    Rp. {{ number_format(session('total_pembayaran', 300000), 0, ',', '.') }}
                </td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    <span class="label label-success"
                          style="font-size:14px; padding:6px 12px;">
                        LUNAS
                    </span>
                </td>
            </tr>
            <tr>
                <th>Tanggal Pembayaran</th>
                <td>{{ session('tanggal_pembayaran', now()->format('d F Y H:i')) }} WIB</td>
            </tr>
        </table>

        {{-- Bukti Pembayaran --}}
        <div class="alert alert-success">
            <h4><strong>✓ Bukti Pembayaran Berhasil</strong></h4>
            <p>
                Pembayaran telah diterima dan diverifikasi.
                Status booking Anda adalah <strong>LUNAS</strong>.
            </p>
        </div>

        {{-- Tombol --}}
        <div class="text-center" style="margin-top:30px;">
            <button onclick="window.print()" class="main-btn">
                <i class="fa fa-print"></i> Cetak Bukti Pembayaran
            </button>

            <a href="{{ url('/') }}" class="primary-btn">
                Kembali ke Beranda
            </a>
        </div>

    </div>
</div>
@endsection