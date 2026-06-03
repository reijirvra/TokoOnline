@extends('v_layouts.app')

@section('content')
<div class="col-md-12">
    <div class="order-summary clearfix">
        <div class="section-title">
            <p>BOOKING</p>
            <h3 class="title">Detail Booking</h3>
        </div>

        {{-- Debugging --}}
        {{ var_dump($booking) }}

        @if(!isset($booking) || !$booking)
            <div class="alert alert-danger">
                <strong>Error:</strong> Data booking tidak ditemukan! 
                <br>Route: {{ Route::current()->getName() }}
                <br>Parameter: {{ json_encode(Route::current()->parameters()) }}
            </div>
        @else

        {{-- Jasa & Paket Section --}}
        <table class="shopping-cart-table table">
            <tr>
                <th>Jasa Makeup</th>
                <th>Paket Makeup</th>
            </tr>
            <tr>
                <td>-</td>
                <td>-</td>
            </tr>
        </table>

        {{-- Data Customer Section --}}
        <h4 style="margin-top: 30px; margin-bottom: 15px;">Data Customer</h4>
        <table class="shopping-cart-table table">
            <tr>
                <th style="width: 30%;">Nama Lengkap</th>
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
                <td>{{ $booking->alamat_lengkap }}<br>
                    <small>{{ $booking->kelurahan }}, {{ $booking->kecamatan }}, {{ $booking->kota }}, {{ $booking->provinsi }} {{ $booking->kode_pos }}</small>
                </td>
            </tr>
        </table>

        {{-- Detail Pembayaran Section --}}
        <h4 style="margin-top: 30px; margin-bottom: 15px;">Detail Pembayaran</h4>
        <table class="shopping-cart-table table">
            <tr>
                <th style="width: 30%;">Metode Pembayaran</th>
                <td>-</td>
            </tr>
            <tr>
                <th>Total Pembayaran</th>
                <td><span class="primary-color"><strong>Rp. 300.000</strong></span></td>
            </tr>
            <tr>
                <th>Jumlah Dibayar</th>
                <td>Rp. 300.000</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>
                    @if($booking->status == 'pending')
                        <span class="label label-warning" style="background-color: #5cb85c; padding: 5px 10px; color: white;">LUNAS</span>
                    @elseif($booking->status == 'confirmed')
                        <span class="label label-success" style="background-color: #5cb85c; padding: 5px 10px; color: white;">CONFIRMED</span>
                    @else
                        <span class="label label-danger" style="background-color: #d9534f; padding: 5px 10px; color: white;">CANCELLED</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Tanggal Pembayaran</th>
                <td>{{ $booking->created_at->format('d M Y H:i') }} WIB</td>
            </tr>
        </table>

        {{-- Detail Jadwal Booking --}}
        <h4 style="margin-top: 30px; margin-bottom: 15px;">Detail Jadwal Booking</h4>
        <table class="shopping-cart-table table">
            <tr>
                <th style="width: 30%;">Tanggal Booking</th>
                <td>{{ \Carbon\Carbon::parse($booking->tanggal_booking)->translatedFormat('d F Y') }}</td>
            </tr>
            <tr>
                <th>Jam Booking</th>
                <td>{{ $booking->jam_booking }}</td>
            </tr>
            <tr>
                <th>Catatan Tambahan</th>
                <td>{{ $booking->catatan ?? '-' }}</td>
            </tr>
            @if($booking->google_maps)
            <tr>
                <th>Link Google Maps</th>
                <td><a href="{{ $booking->google_maps }}" target="_blank">Lihat Lokasi →</a></td>
            </tr>
            @endif
        </table>

        {{-- Success Message --}}
        <div style="background-color: #dff0d8; border: 1px solid #d6e9c6; border-radius: 4px; padding: 15px; margin-top: 30px; margin-bottom: 30px;">
            <p style="margin: 0; color: #3c763d;">
                <strong style="font-size: 16px;">✓ Booking Berhasil Dikonfirmasi</strong><br>
                <span style="font-size: 14px;">Booking Anda telah dikonfirmasi. Silakan tunggu konfirmasi dari tim kami. Status booking Anda adalah <strong>{{ strtoupper($booking->status) }}</strong>.</span>
            </p>
        </div>

        {{-- Payment Method Selection --}}
        <h4 style="margin-top: 30px; margin-bottom: 15px;">Pilih Metode Pembayaran</h4>
        <form action="{{ route('booking.payment') }}" method="POST">
            @csrf

            <div class="form-group">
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
                        <option value="Bank BCA">Bank BCA</option>
                        <option value="Bank Mandiri">Bank Mandiri</option>
                        <option value="Bank BRI">Bank BRI</option>
                        <option value="Bank BNI">Bank BNI</option>
                        <option value="Bank BTN">Bank BTN</option>
                        <option value="Bank CIMB Niaga">Bank CIMB Niaga</option>
                        <option value="Bank Danamon">Bank Danamon</option>
                        <option value="Bank Permata">Bank Permata</option>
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

                <img src="{{ asset('frontend/banner/qris.png') }}"
                    alt="QRIS Payment"
                    class="img-responsive"
                    style="max-width:300px; margin:auto;">

                <br><br>
                <p>Scan barcode QRIS di atas menggunakan aplikasi mobile banking atau e-wallet yang mendukung QRIS.</p>
            </div>

            <div class="pull-left">
                <a href="{{ route('booking.index') }}" class="main-btn">
                    KEMBALI
                </a>
            </div>

            <div class="pull-right">
                <button type="submit"
                        id="btn-bayar"
                        class="primary-btn"
                        style="display:none;">
                    <i class="fa fa-credit-card"></i> BAYAR SEKARANG
                </button>
            </div>

            <div style="clear: both;"></div>
        </form>
    </div>
</div>

<script>
function showPaymentInfo(type) {
    document.getElementById('bank-info').style.display = 'none';
    document.getElementById('ewallet-info').style.display = 'none';
    document.getElementById('qris-info').style.display = 'none';
    document.getElementById('bank-account').style.display = 'none';
    document.getElementById('ewallet-number').style.display = 'none';
    document.getElementById('btn-bayar').style.display = 'none';

    document.getElementById(type + '-info').style.display = 'block';

    if (type === 'qris') {
        document.getElementById('btn-bayar').style.display = 'inline-block';
    }
}

function showBankAccount() {
    var select = document.getElementById('nama_bank');
    var value = select.value;

    if (value !== '') {
        document.getElementById('bank-account').style.display = 'block';
        document.getElementById('bank-name-selected').innerHTML = value;
        document.getElementById('btn-bayar').style.display = 'inline-block';
    } else {
        document.getElementById('bank-account').style.display = 'none';
        document.getElementById('btn-bayar').style.display = 'none';
    }
}

function showEwalletNumber() {
    var select = document.getElementById('jenis_ewallet');
    var value = select.value;

    if (value !== '') {
        document.getElementById('ewallet-number').style.display = 'block';
        document.getElementById('ewallet-name').innerHTML = value;
        document.getElementById('ewallet-phone').innerHTML = '081234567890';
        document.getElementById('btn-bayar').style.display = 'inline-block';
    } else {
        document.getElementById('ewallet-number').style.display = 'none';
        document.getElementById('btn-bayar').style.display = 'none';
    }
}
</script>
        @endif
@endsection
