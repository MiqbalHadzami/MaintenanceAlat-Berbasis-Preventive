@extends('layouts.admin_layout')

@section('title', 'Form Pengembalian')
@section('page_title', 'Form Pengembalian Alat')
@section('page_subtitle', 'Input jam penggunaan untuk trigger preventive maintenance')

@section('admin_content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-semibold"><i class="fa-solid fa-clipboard-check me-2 text-success"></i>Inspeksi Pengembalian Alat</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.pengembalian.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="id_penyewaan" class="form-label fw-semibold">Transaksi Penyewaan <span class="text-danger">*</span></label>
                        <select class="form-select @error('id_penyewaan') is-invalid @enderror" id="id_penyewaan" name="id_penyewaan" required>
                            <option value="">— Pilih penyewaan berjalan —</option>
                            @foreach($penyewaanAktif as $p)
                            @php $alat = $p->detailPenyewaan->first()->alat ?? null; @endphp
                            <option value="{{ $p->id_penyewaan }}" {{ old('id_penyewaan') == $p->id_penyewaan ? 'selected' : '' }}>
                                #{{ $p->id_penyewaan }} — {{ $p->petani->nama_petani ?? 'Petani' }}
                                @if($alat) | {{ $alat->nama_alat }} @endif
                            </option>
                            @endforeach
                        </select>
                        @error('id_penyewaan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @if($penyewaanAktif->isEmpty())
                        <small class="text-warning"><i class="fa-solid fa-info-circle me-1"></i>Tidak ada penyewaan berjalan yang menunggu pengembalian.</small>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="jam_penggunaan" class="form-label fw-semibold">
                            Jam Penggunaan Aktual <span class="text-danger">*</span>
                            <small class="text-muted fw-normal">(Jam mesin aktif/running time selama sewa)</small>
                        </label>
                        <div class="input-group">
                            <input type="number" class="form-control @error('jam_penggunaan') is-invalid @enderror"
                                   id="jam_penggunaan" name="jam_penggunaan" min="1" step="1"
                                   value="{{ old('jam_penggunaan') }}" placeholder="Contoh: 12" required>
                            <span class="input-group-text">jam</span>
                        </div>
                        @error('jam_penggunaan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="kondisi_alat" class="form-label fw-semibold">Kondisi Fisik Alat <span class="text-danger">*</span></label>
                        <select class="form-select @error('kondisi_alat') is-invalid @enderror" id="kondisi_alat" name="kondisi_alat" required onchange="toggleKerusakan(this.value)">
                            <option value="">— Pilih kondisi —</option>
                            <option value="baik" {{ old('kondisi_alat') === 'baik' ? 'selected' : '' }}>Baik (Siap disewa kembali)</option>
                            <option value="cukup" {{ old('kondisi_alat') === 'cukup' ? 'selected' : '' }}>Cukup (Baret/aus wajar, kena denda 20% sewa)</option>
                            <option value="rusak" {{ old('kondisi_alat') === 'rusak' ? 'selected' : '' }}>Rusak Berat (Butuh servis besar, kena denda 50% sewa)</option>
                        </select>
                        @error('kondisi_alat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <!-- Input Detail Kerusakan (Tampil jika Cukup / Rusak) -->
                    <div id="section-kerusakan" style="display: none;" class="p-3 bg-light rounded-3 mb-3 border">
                        <div class="mb-3">
                            <label for="catatan_kerusakan" class="form-label fw-semibold">Catatan Kerusakan <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('catatan_kerusakan') is-invalid @enderror"
                                      id="catatan_kerusakan" name="catatan_kerusakan" rows="3"
                                      placeholder="Jelaskan detail kerusakan fisik alat... / bagian yang rusak">{{ old('catatan_kerusakan') }}</textarea>
                            @error('catatan_kerusakan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-0">
                            <label for="foto_kerusakan" class="form-label fw-semibold">Foto Bukti Kerusakan</label>
                            <input type="file" class="form-control @error('foto_kerusakan') is-invalid @enderror"
                                   id="foto_kerusakan" name="foto_kerusakan" accept="image/*">
                            @error('foto_kerusakan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <small class="text-muted">Maksimal file 2MB (jpg, jpeg, png)</small>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="hasil_inspeksi" class="form-label fw-semibold">Hasil Inspeksi / Keterangan Lain</label>
                        <textarea class="form-control @error('hasil_inspeksi') is-invalid @enderror"
                                  id="hasil_inspeksi" name="hasil_inspeksi" rows="3"
                                  placeholder="Catatan kondisi keseluruhan setelah penyerahan kembali...">{{ old('hasil_inspeksi') }}</textarea>
                        @error('hasil_inspeksi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="alert alert-info small">
                        <i class="fa-solid fa-info-circle me-1"></i>
                        Sistem akan otomatis menghitung denda keterlambatan (Rp 50.000/hari) dan denda kerusakan (jika ada). Jam operasional mesin juga akan diakumulasikan ke database alat secara otomatis.
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success" {{ $penyewaanAktif->isEmpty() ? 'disabled' : '' }}>
                            <i class="fa-solid fa-save me-1"></i> Proses Pengembalian
                        </button>
                        <a href="{{ route('admin.pengembalian.index') }}" class="btn btn-outline-secondary">Lihat Riwayat</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleKerusakan(val) {
        const sect = document.getElementById('section-kerusakan');
        const catatan = document.getElementById('catatan_kerusakan');
        if (val === 'cukup' || val === 'rusak') {
            sect.style.display = 'block';
            catatan.setAttribute('required', 'required');
        } else {
            sect.style.display = 'none';
            catatan.removeAttribute('required');
        }
    }

    // Trigger on load if validation error occurred
    document.addEventListener("DOMContentLoaded", function() {
        const val = document.getElementById('kondisi_alat').value;
        toggleKerusakan(val);
    });
</script>
@endsection
