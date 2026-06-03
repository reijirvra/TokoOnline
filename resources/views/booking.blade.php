@extends('v_layouts.app')

@section('content')
<div class="col-md-12">
    <div class="order-summary clearfix">
        <div class="section-title">
            <p>BOOKING</p>
            <h3 class="title">Detail Pemesanan</h3>
        </div>

        {{-- Pesan sukses --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('booking.store') }}" method="POST">
            @csrf

            {{-- Tanggal dan Jam Booking --}}
            <div class="form-group">
                <label>Tanggal Booking</label>
                <input type="date"
                       name="tanggal_booking"
                       class="form-control @error('tanggal_booking') is-invalid @enderror"
                       required
                       value="{{ old('tanggal_booking') }}">
                @error('tanggal_booking')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Jam Booking</label>
                <input type="time"
                       name="jam_booking"
                       class="form-control @error('jam_booking') is-invalid @enderror"
                       required
                       value="{{ old('jam_booking') }}">
                @error('jam_booking')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Catatan Tambahan (Opsional)</label>
                <textarea name="catatan"
                          class="form-control @error('catatan') is-invalid @enderror"
                          rows="3"
                          placeholder="Masukkan catatan tambahan...">{{ old('catatan') }}</textarea>
                @error('catatan')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            {{-- Pesan Error Validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    <strong>Mohon periksa kembali input Anda:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text"
                    name="nama_customer"
                    class="form-control @error('nama_customer') is-invalid @enderror"
                    placeholder="Masukkan nama lengkap"
                    required
                    value="{{ old('nama_customer') }}">
                @error('nama_customer')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>No. WhatsApp</label>
                <input type="text"
                    name="no_wa"
                    class="form-control @error('no_wa') is-invalid @enderror"
                    placeholder="08xxxxxxxxxx"
                    required
                    value="{{ old('no_wa') }}">
                @error('no_wa')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email"
                    name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="contoh@email.com"
                    value="{{ old('email') }}">
                @error('email')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Provinsi</label>
                <input type="text"
                    name="provinsi"
                    class="form-control @error('provinsi') is-invalid @enderror"
                    list="list-provinsi"
                    placeholder="Ketik atau pilih provinsi"
                    required
                    value="{{ old('provinsi') }}">
                @error('provinsi')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
                <datalist id="list-provinsi">
                    <option value="Aceh">
                    <option value="Sumatera Utara">
                    <option value="Sumatera Barat">
                    <option value="Riau">
                    <option value="Kepulauan Riau">
                    <option value="Jambi">
                    <option value="Sumatera Selatan">
                    <option value="Bangka Belitung">
                    <option value="Bengkulu">
                    <option value="Lampung">
                    <option value="DKI Jakarta">
                    <option value="Jawa Barat">
                    <option value="Banten">
                    <option value="Jawa Tengah">
                    <option value="DI Yogyakarta">
                    <option value="Jawa Timur">
                    <option value="Bali">
                    <option value="Nusa Tenggara Barat">
                    <option value="Nusa Tenggara Timur">
                    <option value="Kalimantan Barat">
                    <option value="Kalimantan Tengah">
                    <option value="Kalimantan Selatan">
                    <option value="Kalimantan Timur">
                    <option value="Kalimantan Utara">
                    <option value="Sulawesi Utara">
                    <option value="Gorontalo">
                    <option value="Sulawesi Tengah">
                    <option value="Sulawesi Barat">
                    <option value="Sulawesi Selatan">
                    <option value="Sulawesi Tenggara">
                    <option value="Maluku">
                    <option value="Maluku Utara">
                    <option value="Papua">
                    <option value="Papua Barat">
                    <option value="Papua Selatan">
                    <option value="Papua Tengah">
                    <option value="Papua Pegunungan">
                    <option value="Papua Barat Daya">
                </datalist>
            </div>

            <div class="form-group">
                <label>Kabupaten / Kota</label>
                <input type="text"
                    name="kota"
                    class="form-control @error('kota') is-invalid @enderror"
                    list="list-kota"
                    placeholder="Ketik atau pilih kabupaten/kota"
                    required
                    value="{{ old('kota') }}">
                @error('kota')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
                <datalist id="list-kota">
                    <option value="Medan">
                    <option value="Binjai">
                    <option value="Deli Serdang">
                    <option value="Jakarta Pusat">
                    <option value="Jakarta Selatan">
                    <option value="Bandung">
                    <option value="Bekasi">
                    <option value="Bogor">
                    <option value="Depok">
                    <option value="Semarang">
                    <option value="Yogyakarta">
                    <option value="Surabaya">
                    <option value="Malang">
                    <option value="Denpasar">
                    <option value="Makassar">
                    <option value="Palembang">
                    <option value="Pekanbaru">
                    <option value="Batam">
                    <option value="Pontianak">
                    <option value="Balikpapan">
                </datalist>
            </div>

            <div class="form-group">
                <label>Kecamatan</label>
                <input type="text"
                    name="kecamatan"
                    class="form-control @error('kecamatan') is-invalid @enderror"
                    list="list-kecamatan"
                    placeholder="Ketik atau pilih kecamatan"
                    required
                    value="{{ old('kecamatan') }}">
                @error('kecamatan')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
                <datalist id="list-kecamatan">
                    <option value="Medan Denai">
                    <option value="Medan Amplas">
                    <option value="Medan Area">
                    <option value="Cengkareng">
                    <option value="Kebayoran Baru">
                    <option value="Coblong">
                    <option value="Sukajadi">
                    <option value="Tembalang">
                    <option value="Lowokwaru">
                    <option value="Kuta">
                </datalist>
            </div>

            <div class="form-group">
                <label>Kelurahan / Desa</label>
                <input type="text"
                    name="kelurahan"
                    class="form-control"
                    list="list-kelurahan"
                    placeholder="Ketik atau pilih kelurahan/desa"
                    required>

                <datalist id="list-kelurahan">
                    <option value="Tegal Sari">
                    <option value="Binjai">
                    <option value="Cipete Selatan">
                    <option value="Kemanggisan">
                    <option value="Pasteur">
                    <option value="Mulyorejo">
                    <option value="Sumbersari">
                    <option value="Sanur">
                </datalist>
            </div>

            <div class="form-group">
                <label>Kode Pos</label>
                <input type="text"
                    name="kode_pos"
                    class="form-control"
                    list="list-kode-pos"
                    placeholder="Ketik atau pilih kode pos"
                    required>

                <datalist id="list-kode-pos">
                    <option value="20153">
                    <option value="20227">
                    <option value="10110">
                    <option value="12150">
                    <option value="40161">
                    <option value="60293">
                    <option value="65145">
                    <option value="80227">
                    <option value="90231">
                </datalist>
            </div>

            <div class="form-group">
                <label>Alamat Lengkap</label>
                <textarea name="alamat_lengkap"
                        class="form-control"
                        rows="4"
                        placeholder="Masukkan nama jalan, nomor rumah, RT/RW, patokan lokasi"
                        required></textarea>
            </div>

            <div class="form-group">
                <label>Link Google Maps (Opsional)</label>
                <input type="url"
                    name="google_maps"
                    class="form-control"
                    placeholder="https://maps.google.com/...">
            </div>

            <div class="pull-left">
                <a href="{{ url()->previous() }}" class="main-btn">
                    Kembali
                </a>
            </div>

            <div class="pull-right">
                <button type="submit" class="primary-btn">KONFIRMASI BOOKING</button>
            </div>
        </form>
    </div>
</div>
@endsection