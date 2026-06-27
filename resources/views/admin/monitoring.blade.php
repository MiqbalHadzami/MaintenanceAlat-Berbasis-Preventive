@extends('layouts.admin_layout')

@section('title', 'Pemantauan Real Time')
@section('page_title', 'Pemantauan Kesehatan Mesin')
@section('page_subtitle', 'Data diperbarui otomatis setiap 15 detik')

@section('admin_content')
<div class="row g-3 mb-4" id="statsRow">
    <div class="col-6 col-md-3">
        <div class="card kpi-card border-0 h-100">
            <div class="card-body text-center">
                <p class="text-muted small mb-1">Total Alat</p>
                <h3 class="mb-0 fw-bold" id="statTotal">—</h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card kpi-card border-0 h-100 border-danger">
            <div class="card-body text-center">
                <p class="text-muted small mb-1">Alat Kritis</p>
                <h3 class="mb-0 fw-bold text-danger" id="statKritis">—</h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card kpi-card border-0 h-100">
            <div class="card-body text-center">
                <p class="text-muted small mb-1">Maintenance</p>
                <h3 class="mb-0 fw-bold text-warning" id="statMaintenance">—</h3>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card kpi-card border-0 h-100">
            <div class="card-body text-center">
                <p class="text-muted small mb-1">Transaksi Aktif</p>
                <h3 class="mb-0 fw-bold" id="statTransaksi">—</h3>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small">
        <i class="fa-solid fa-sync fa-spin me-1" id="syncIcon"></i>
        Terakhir diperbarui: <strong id="lastUpdate">—</strong>
    </span>
    <span class="badge bg-success" id="liveBadge"><i class="fa-solid fa-circle me-1" style="font-size:0.5rem;"></i> LIVE</span>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold"><i class="fa-solid fa-heart-pulse me-2 text-danger"></i>Status Real Time Semua Alat</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Alat</th>
                        <th>Jam / Threshold</th>
                        <th>Penggunaan</th>
                        <th>Sisa Umur</th>
                        <th>Status</th>
                        <th>Kelayakan Sewa</th>
                    </tr>
                </thead>
                <tbody id="monitoringBody">
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Memuat data...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const monitoringUrl = @json(route('admin.monitoring.data'));

    function statusBadge(status) {
        const map = {
            tersedia: 'success',
            disewa: 'primary',
            maintenance: 'warning',
            rusak: 'danger'
        };
        return `<span class="badge bg-${map[status] || 'secondary'}-subtle text-${map[status] || 'secondary'} border">${status}</span>`;
    }

    function kesehatanBadge(s) {
        const map = {
            baik: 'success',
            perlu_perawatan: 'warning',
            rusak: 'danger'
        };
        return `<span class="badge bg-${map[s] || 'secondary'}-subtle text-${map[s] || 'secondary'}">${s.replace('_',' ')}</span>`;
    }

    async function fetchMonitoring() {
        try {
            const res = await fetch(monitoringUrl, {
                headers: {
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();

            document.getElementById('statTotal').textContent = data.stats.total_alat;
            document.getElementById('statKritis').textContent = data.stats.alat_kritis;
            document.getElementById('statMaintenance').textContent = data.stats.alat_maintenance;
            document.getElementById('statTransaksi').textContent = data.stats.transaksi_berjalan;
            document.getElementById('lastUpdate').textContent = data.stats.updated_at;

            const tbody = document.getElementById('monitoringBody');
            if (!data.alat.length) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada data.</td></tr>';
                return;
            }

            tbody.innerHTML = data.alat.map(a => `
                <tr class="${a.kritis ? 'row-critical' : ''}">
                    <td class="ps-3">
                        ${a.kritis ? '<i class="fa-solid fa-bell text-danger me-1"></i>' : ''}
                        <strong>${a.nama_alat}</strong><br>
                        <small class="text-muted">${a.kategori}</small>
                    </td>
                    <td class="${a.kritis ? 'text-danger fw-bold' : ''}">${a.jam_operasional} / ${a.threshold_jam} jam</td>
                    <td>
                        <div class="progress" style="height:8px;min-width:80px;">
                            <div class="progress-bar ${a.kritis ? 'bg-danger' : 'bg-success'}" style="width:${a.persen_penggunaan}%"></div>
                        </div>
                        <small class="text-muted">${a.persen_penggunaan}%</small>
                    </td>
                    <td>
                        <span class="badge bg-${a.sisa_umur <= 30 ? 'danger' : (a.sisa_umur <= 70 ? 'warning text-dark' : 'success')}-subtle text-${a.sisa_umur <= 30 ? 'danger' : (a.sisa_umur <= 70 ? 'dark' : 'success')}">
                            ${a.sisa_umur}%
                        </span>
                    </td>
                    <td>${statusBadge(a.status)} ${kesehatanBadge(a.status_kesehatan)}</td>
                    <td>${a.layak_disewa === 'ya'
                        ? '<span class="badge bg-success">Layak</span>'
                        : '<span class="badge bg-danger">Tidak Layak</span>'}</td>
                </tr>
            `).join('');
        } catch (e) {
            console.error('Monitoring fetch error:', e);
        }
    }

    fetchMonitoring();
    setInterval(fetchMonitoring, 15000);
</script>
@endsection