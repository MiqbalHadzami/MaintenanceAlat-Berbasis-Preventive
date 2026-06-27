@extends('layouts.app')

@section('title', 'Ajukan Sewa')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('katalog.index') }}">Katalog</a></li>
            <li class="breadcrumb-item active">Form Pengajuan Sewa</li>
        </ol>
    </nav>

    <div class="row g-4">
        {{-- Ringkasan Alat --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <span class="badge bg-success-subtle text-success border mb-2">
                        {{ $alat->kategoriAlat->nama_kategori ?? 'Umum' }}
                    </span>
                    <h4 class="fw-bold">{{ $alat->nama_alat }}</h4>
                    <p class="text-muted small">{{ $alat->deskripsi }}</p>

                    @php
                    $persen = $alat->threshold_jam > 0
                    ? min(100, round(($alat->jam_operasional / $alat->threshold_jam) * 100))
                    : 0;
                    $meterColor = $persen >= 85 ? '#dc3545' : ($persen >= 60 ? '#ffc107' : '#40916c');
                    @endphp

                    <div class="p-3 bg-light rounded mb-3">
                        <h6 class="fw-semibold small mb-2"><i class="fa-solid fa-heart-pulse me-1"></i> Indikator Kesehatan</h6>
                        <div class="d-flex justify-content-between small mb-1">
                            <span>Skor Kesehatan</span>
                            <strong style="color:{{ $meterColor }}">{{ $alat->skor_kesehatan }}%</strong>
                        </div>
                        <div class="health-bar-track mb-2">
                            <div class="health-bar-fill" style="width:{{ 100 - $persen }}%; background:{{ $meterColor }};"></div>
                        </div>
                        <div class="small text-muted">
                            Jam operasional: <strong>{{ $alat->jam_operasional }}</strong> / {{ $alat->threshold_jam }} jam
                        </div>
                    </div>

                    <p class="fs-4 fw-bold text-success mb-0">
                        Rp {{ number_format($alat->harga_sewa, 0, ',', '.') }}
                        <span class="fs-6 text-muted fw-normal">/ hari</span>
                    </p>
                </div>
            </div>
        </div>

        {{-- Form Booking --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold"><i class="fa-solid fa-calendar-check me-2 text-success"></i>Form Pengajuan Sewa</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('pelanggan.penyewaan.store') }}" method="POST" id="formSewa" enctype="multipart/form-data">
                        @csrf
                        {{-- AMAN: Harga sewa disimpan di data-attribute HTML agar JS tidak error --}}
                        <input type="hidden" name="id_alat" id="id_alat" value="{{ $alat->id_alat }}" data-harga="{{ $alat->harga_sewa }}">

                        {{-- Input Waktu --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Tanggal Ambil <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_ambil') is-invalid @enderror"
                                    id="tanggal_ambil" name="tanggal_ambil"
                                    value="{{ old('tanggal_ambil', date('Y-m-d')) }}"
                                    min="{{ date('Y-m-d') }}" required>
                                @error('tanggal_ambil')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Lama Sewa (hari) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('lama_sewa') is-invalid @enderror"
                                    id="lama_sewa" name="lama_sewa" min="1" max="30"
                                    value="{{ old('lama_sewa', 1) }}" required>
                                @error('lama_sewa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- Input Metode Logistik --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Metode Pengiriman Alat <span class="text-danger">*</span></label>
                            <select name="metode_pengiriman" id="metode_pengiriman" class="form-select @error('metode_pengiriman') is-invalid @enderror">
                                <option value="ambil_sendiri" {{ old('metode_pengiriman') == 'ambil_sendiri' ? 'selected' : '' }}>Ambil Sendiri di Pool (Rp 0)</option>
                                <option value="diantarkan" {{ old('metode_pengiriman') == 'diantarkan' ? 'selected' : '' }}>Diantarkan Kurir ke Lokasi / Lahan</option>
                            </select>
                            @error('metode_pengiriman')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Wrapper Pilihan Kota & Alamat --}}
                        <div id="wrapper-diantarkan" class="d-none">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Pilih Kota Tujuan <span class="text-danger">*</span></label>
                                <select name="id_wilayah" id="id_wilayah" class="form-select @error('id_wilayah') is-invalid @enderror">
                                    <option value="">-- Pilih Kota --</option>
                                    @foreach($daftarWilayah as $wilayah)
                                    <option value="{{ $wilayah->id_wilayah }}" data-tarif="{{ $wilayah->tarif_ongkir }}" {{ old('id_wilayah') == $wilayah->id_wilayah ? 'selected' : '' }}>
                                        {{ $wilayah->nama_kota }} (Rp {{ number_format($wilayah->tarif_ongkir, 0, ',', '.') }})
                                    </option>
                                    @endforeach
                                </select>
                                @error('id_wilayah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Detail Alamat Lokasi Sawah <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('alamat_tujuan') is-invalid @enderror" id="alamat_tujuan" name="alamat_tujuan" rows="2"
                                    placeholder="Sebutkan nama jalan, nama blok sawah, RT/RW, desa/kecamatan...">{{ old('alamat_tujuan') }}</textarea>
                                @error('alamat_tujuan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Foto Data Diri (KTP / Identitas) <span class="text-danger">*</span></label>
                            <input type="file" class="form-control @error('foto_diri') is-invalid @enderror" id="foto_diri" name="foto_diri" accept="image/*" required>
                            <div class="form-text">Unggah foto KTP atau kartu identitas resmi Anda (Format: JPG, PNG, JPEG, maks. 2MB).</div>
                            @error('foto_diri')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Catatan Tambahan (opsional)</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="2"
                                placeholder="Kebutuhan khusus atau pesan untuk admin...">{{ old('catatan') }}</textarea>
                        </div>

                        {{-- Ringkasan Estimasi Biaya --}}
                        <div class="p-3 bg-success-subtle rounded mb-4">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="small">Harga sewa / hari</span>
                                <span class="small">Rp {{ number_format($alat->harga_sewa, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="small">Lama sewa</span>
                                <span class="small" id="displayLama">1 hari</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="small">Ongkos Kirim</span>
                                <span class="small text-danger" id="displayOngkir">Rp 0</span>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between fw-bold">
                                <span>Estimasi Total</span>
                                <span class="text-success" id="displayTotal">Rp {{ number_format($alat->harga_sewa, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success px-4">
                                <i class="fa-solid fa-paper-plane me-1"></i> Ajukan Sewa
                            </button>
                            <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- JAVASCRIPT MURNI BEBAS DARI SYNTX BLADE YANG ERROR --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputAlat = document.getElementById('id_alat');
        const hargaSewa = parseFloat(inputAlat.getAttribute('data-harga')) || 0;

        const selectMetode = document.getElementById('metode_pengiriman');
        const inputLama = document.getElementById('lama_sewa');
        const wrapperDiantarkan = document.getElementById('wrapper-diantarkan');
        const selectWilayah = document.getElementById('id_wilayah');
        const alamatTujuan = document.getElementById('alamat_tujuan');

        function toggleLogistik() {
            if (selectMetode.value === 'diantarkan') {
                // 1. Tampilkan kontainer form pengiriman
                wrapperDiantarkan.classList.remove('d-none');

                // 2. Buat kolom kota dan alamat menjadi WAJIB diisi
                selectWilayah.required = true;
                alamatTujuan.required = true;
            } else {
                // 3. Sembunyikan kontainer form pengiriman jika pilih ambil sendiri
                wrapperDiantarkan.classList.add('d-none');

                // 4. MATIKAN validasi wajib diisi agar lolos submit browser (KUNCI PERBAIKAN)
                selectWilayah.required = false;
                alamatTujuan.required = false;

                // 5. Bersihkan sisa data/pilihan yang sempat diinput sebelumnya
                selectWilayah.value = '';
                alamatTujuan.value = '';
            }
            // Perbarui kalkulasi harga
            updateTotal();
        }

        function updateTotal() {
            const lama = parseInt(inputLama.value) || 1;
            const biayaSewaTotal = hargaSewa * lama;
            let biayaOngkir = 0;

            if (selectMetode.value === 'diantarkan' && selectWilayah.value !== '') {
                const pilihanKota = selectWilayah.options[selectWilayah.selectedIndex];
                if (pilihanKota) {
                    biayaOngkir = parseFloat(pilihanKota.getAttribute('data-tarif')) || 0;
                }
            }

            const grandTotal = biayaSewaTotal + biayaOngkir;

            document.getElementById('displayLama').textContent = lama + ' hari';
            document.getElementById('displayOngkir').textContent = 'Rp ' + biayaOngkir.toLocaleString('id-ID');
            document.getElementById('displayTotal').textContent = 'Rp ' + grandTotal.toLocaleString('id-ID');
        }

        // Daftarkan trigger event listener
        selectMetode.addEventListener('change', toggleLogistik);
        inputLama.addEventListener('input', updateTotal);
        selectWilayah.addEventListener('change', updateTotal);

        // Jalankan inisialisasi awal saat pertama kali halaman terbuka
        toggleLogistik();
        updateTotal();
    });
</script>
@endsection