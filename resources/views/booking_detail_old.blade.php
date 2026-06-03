@extends('v_layouts.app')

@section('content')
<div class="col-md-12">
    <div class="order-summary clearfix">
        <div class="section-title">
            <p>BOOKING</p>
            <h3 class="title">Detail Pemesanan</h3>
        </div>

        {{-- Data Customer --}}
        <h4>Data Customer</h4>
        <table class="shopping-cart-table table">
            <tr>
                <th>Nama Lengkap</th>
                <td>{{ $booking->nama_customer }}</td>
            </tr>
            <tr>
                <th>No. WhatsApp</th>
                <td>{{ $booking->no_wa }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $booking->email ?? '-' }}</td>
            </tr>
            <tr>
                <th>Alamat Lengkap</th>
                <td>{{ $booking->alamat_lengkap }}</td>
            </tr>
        </table>

        {{-- Detail Pemesanan --}}
        <h4>Detail Pemesanan</h4>
        <table class="shopping-cart-table table">
            <tr>
                <th>Tanggal Booking</th>
                <td>{{ \Carbon\Carbon::parse($booking->tanggal_booking)->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <th>Jam Booking</th>
                <td>{{ $booking->jam_booking }}</td>
            </tr>
            <tr>
                <th>Catatan Tambahan</th>
                <td>{{ $booking->catatan ?? '-' }}</td>
            </tr>
            <tr>
                <th>Google Maps</th>
                <td>
                    @if($booking->google_maps)
                        <a href="{{ $booking->google_maps }}" target="_blank">Lihat Lokasi</a>
                    @else
                        -
                    @endif
                </td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    @if($booking->status == 'pending')
                        <span class="label label-warning">PENDING</span>
                    @elseif($booking->status == 'confirmed')
                        <span class="label label-success">CONFIRMED</span>
                    @else
                        <span class="label label-danger">CANCELLED</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Total Pembayaran</th>
                <td><strong class="primary-color">Rp. 300.000</strong></td>
            </tr>
        </table>

        <form action="{{ route('booking.payment') }}" method="POST">
            @csrf

        {{-- Pilihan Metode Pembayaran --}}
        <div class="form-group">
            <label><strong>Pilih Metode Pembayaran</strong></label>

            <div class="radio">
                <label>
                    <input type="radio"
                        name="metode_pembayaran"
                        value="Transfer Bank"
                        required
                        onclick="showPaymentInfo('bank')">
                    Transfer Bank
                </label>
            </div>

            <div class="radio">
                <label>
                    <input type="radio"
                        name="metode_pembayaran"
                        value="E-Wallet"
                        onclick="showPaymentInfo('ewallet')">
                    E-Wallet
                </label>
            </div>

            <div class="radio">
                <label>
                    <input type="radio"
                        name="metode_pembayaran"
                        value="QRIS"
                        onclick="showPaymentInfo('qris')">
                    QRIS
                </label>
            </div>
        </div>

        {{-- Informasi Transfer Bank --}}
        <div id="bank-info" class="alert alert-info" style="display:none;">
            <strong>Pilih Bank Tujuan</strong><br><br>

            <div class="form-group">
                <select name="nama_bank"
                        id="nama_bank"
                        class="form-control"
                        onchange="showBankAccount()">
                    <option value="">-- Pilih Bank --</option>

                    {{-- Bank BUMN --}}
                    <option value="Bank BCA">Bank BCA</option>
                    <option value="Bank Mandiri">Bank Mandiri</option>
                    <option value="Bank BRI">Bank BRI</option>
                    <option value="Bank BNI">Bank BNI</option>
                    <option value="Bank BTN">Bank BTN</option>

                    {{-- Bank Swasta --}}
                    <option value="Bank CIMB Niaga">Bank CIMB Niaga</option>
                    <option value="Bank Danamon">Bank Danamon</option>
                    <option value="Bank Permata">Bank Permata</option>
                    <option value="Bank OCBC NISP">Bank OCBC NISP</option>
                    <option value="Bank Panin">Bank Panin</option>
                    <option value="Bank Maybank Indonesia">Bank Maybank Indonesia</option>
                    <option value="Bank Mega">Bank Mega</option>
                    <option value="Bank Sinarmas">Bank Sinarmas</option>
                    <option value="Bank Bukopin">Bank Bukopin</option>
                    <option value="Bank UOB Indonesia">Bank UOB Indonesia</option>
                    <option value="Bank DBS Indonesia">Bank DBS Indonesia</option>
                    <option value="Bank HSBC Indonesia">Bank HSBC Indonesia</option>
                    <option value="Bank Commonwealth">Bank Commonwealth</option>
                    <option value="Bank Jago">Bank Jago</option>
                    <option value="Bank Neo Commerce">Bank Neo Commerce</option>
                    <option value="Bank Seabank Indonesia">Bank Seabank Indonesia</option>
                    <option value="Bank Allo Bank">Bank Allo Bank</option>
                    <option value="Bank Amar Indonesia">Bank Amar Indonesia</option>
                    <option value="Bank BTPN">Bank BTPN</option>
                    <option value="Bank BTPN Syariah">Bank BTPN Syariah</option>

                    {{-- Bank Syariah --}}
                    <option value="Bank Syariah Indonesia (BSI)">Bank Syariah Indonesia (BSI)</option>
                    <option value="Bank Muamalat">Bank Muamalat</option>

                    {{-- Bank Digital --}}
                    <option value="Jenius (BTPN)">Jenius (BTPN)</option>
                    <option value="Blu by BCA Digital">Blu by BCA Digital</option>

                    {{-- Bank Daerah --}}
                    <option value="Bank DKI">Bank DKI</option>
                    <option value="Bank Jabar Banten (BJB)">Bank Jabar Banten (BJB)</option>
                    <option value="Bank Jateng">Bank Jateng</option>
                    <option value="Bank Jatim">Bank Jatim</option>
                    <option value="Bank Nagari">Bank Nagari</option>
                    <option value="Bank Sumut">Bank Sumut</option>
                    <option value="Bank Sumsel Babel">Bank Sumsel Babel</option>
                    <option value="Bank Kalbar">Bank Kalbar</option>
                    <option value="Bank Kaltimtara">Bank Kaltimtara</option>
                    <option value="Bank Kalsel">Bank Kalsel</option>
                    <option value="Bank Sulselbar">Bank Sulselbar</option>
                    <option value="Bank Papua">Bank Papua</option>
                    <option value="Bank NTB Syariah">Bank NTB Syariah</option>
                    <option value="Bank NTT">Bank NTT</option>
                    <option value="Bank Lampung">Bank Lampung</option>
                    <option value="Bank Aceh Syariah">Bank Aceh Syariah</option>
                    <option value="Bank Bengkulu">Bank Bengkulu</option>
                    <option value="Bank Riau Kepri">Bank Riau Kepri</option>
                    <option value="Bank Maluku Malut">Bank Maluku Malut</option>
                    <option value="Bank SulutGo">Bank SulutGo</option>
                </select>
            </div>

            <div id="bank-account" style="display:none; margin-top:10px;">
                <strong>Bank Tujuan:</strong><br>
                <span id="bank-name-selected"></span><br>
                <strong>No. Rekening: 1234567899</strong><br>
                Atas Nama: <strong>Radhitya</strong>
            </div>
        </div>

        {{-- Informasi E-Wallet --}}
        <div id="ewallet-info" class="alert alert-success" style="display:none;">
            <strong>Pilih E-Wallet</strong><br><br>

            <div class="form-group">
                <select name="jenis_ewallet"
                        id="jenis_ewallet"
                        class="form-control"
                        onchange="showEwalletNumber()">
                    <option value="">-- Pilih E-Wallet --</option>
                    <option value="DANA">DANA</option>
                    <option value="GoPay">GoPay</option>
                    <option value="OVO">OVO</option>
                    <option value="ShopeePay">ShopeePay</option>
                </select>
            </div>

            <div id="ewallet-number" style="display:none; margin-top:10px;">
                <strong>Nomor Pembayaran:</strong><br>
                <span id="ewallet-name"></span><br>
                <strong id="ewallet-phone">081978643241</strong><br>
                Atas Nama: <strong>Radhitya</strong>
            </div>
        </div>

        {{-- QRIS --}}
        <div id="qris-info" class="alert alert-warning text-center" style="display:none;">
            <strong>Scan QRIS Berikut</strong><br><br>

            <img src="{{ asset('frontend/banner/quris.png') }}"
                alt="QRIS Payment"
                class="img-responsive"
                style="max-width:300px; margin:auto;">

            <br><br>
            <p>
                Scan barcode QRIS di atas menggunakan aplikasi
                mobile banking atau e-wallet yang mendukung QRIS.
            </p>
        </div>

        <div class="pull-left">
            <a href="{{ route('booking.index') }}" class="main-btn">
                KEMBALI
            </a>
        </div>

        {{-- Tombol Bayar Sekarang (awalnya disembunyikan) --}}
        <div class="pull-right">
            <button type="submit"
                    id="btn-bayar"
                    class="primary-btn"
                    style="display:none;">
                <i class="fa fa-credit-card"></i> BAYAR SEKARANG
            </button>
        </div>

        <div style="clear: both;"></div>

<script>
function showPaymentInfo(type) {
    // Sembunyikan semua informasi pembayaran
    document.getElementById('bank-info').style.display = 'none';
    document.getElementById('ewallet-info').style.display = 'none';
    document.getElementById('qris-info').style.display = 'none';

    // Sembunyikan detail tambahan
    document.getElementById('bank-account').style.display = 'none';
    document.getElementById('ewallet-number').style.display = 'none';

    // Sembunyikan tombol bayar
    document.getElementById('btn-bayar').style.display = 'none';

    // Tampilkan metode yang dipilih
    document.getElementById(type + '-info').style.display = 'block';

    // Jika QRIS dipilih, langsung tampilkan tombol bayar
    if (type === 'qris') {
        document.getElementById('btn-bayar').style.display = 'inline-block';
    }
}

function showBankAccount() {
    var select = document.getElementById('nama_bank');
    var value = select.value;

    if (value !== '') {
        // Tampilkan rekening tujuan
        document.getElementById('bank-account').style.display = 'block';
        document.getElementById('bank-name-selected').innerHTML = value;

        // Setelah bank dipilih, tampilkan tombol bayar
        document.getElementById('btn-bayar').style.display = 'inline-block';
    } else {
        // Jika belum memilih bank
        document.getElementById('bank-account').style.display = 'none';
        document.getElementById('btn-bayar').style.display = 'none';
    }
}

function showEwalletNumber() {
    var select = document.getElementById('jenis_ewallet');
    var value = select.value;

    if (value !== '') {
        // Tampilkan nomor pembayaran e-wallet
        document.getElementById('ewallet-number').style.display = 'block';
        document.getElementById('ewallet-name').innerHTML = value;
        document.getElementById('ewallet-phone').innerHTML = '081234567890';

        // Setelah e-wallet dipilih, tampilkan tombol bayar
        document.getElementById('btn-bayar').style.display = 'inline-block';
    } else {
        // Jika belum memilih e-wallet
        document.getElementById('ewallet-number').style.display = 'none';
        document.getElementById('btn-bayar').style.display = 'none';
    }
}
</script>
@endsection