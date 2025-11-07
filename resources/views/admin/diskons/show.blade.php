@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h5>Detail Diskon</h5>
                <div class="card-header-right">
                    <a href="{{ route('admin.diskons.index') }}" class="btn btn-sm btn-secondary">
                        <i class="ti-arrow-left"></i> Back
                    </a>
                    <button onclick="editDiskon()" class="btn btn-sm btn-warning">
                        <i class="ti-pencil"></i> Edit
                    </button>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="mb-3">Informasi Diskon</h6>
                        <table class="table table-borderless">
                            <tr>
                                <td width="180"><strong>Nama Diskon:</strong></td>
                                <td id="diskonNama">-</td>
                            </tr>
                            <tr>
                                <td><strong>Tipe:</strong></td>
                                <td id="diskonTipe">-</td>
                            </tr>
                            <tr>
                                <td><strong>Nilai Regular:</strong></td>
                                <td id="diskonNilai">-</td>
                            </tr>
                            <tr>
                                <td><strong>Nilai Member:</strong></td>
                                <td id="diskonNilaiMember">-</td>
                            </tr>
                            <tr>
                                <td><strong>Min. Pembelian:</strong></td>
                                <td id="diskonMinimal">-</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="mb-3">Status & Periode</h6>
                        <table class="table table-borderless">
                            <tr>
                                <td width="180"><strong>Status Aktif:</strong></td>
                                <td id="diskonActive">-</td>
                            </tr>
                            <tr>
                                <td><strong>Member Only:</strong></td>
                                <td id="diskonMemberOnly">-</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Mulai:</strong></td>
                                <td id="diskonMulai">-</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Berakhir:</strong></td>
                                <td id="diskonBerakhir">-</td>
                            </tr>
                            <tr>
                                <td><strong>Status Periode:</strong></td>
                                <td id="diskonStatusPeriode">-</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <hr>
                
                <h6 class="mb-3">Riwayat Penggunaan</h6>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Customer</th>
                                <th>Total Belanja</th>
                                <th>Diskon Diberikan</th>
                                <th>Total Akhir</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody id="transaksiTable">
                            <tr><td colspan="6" class="text-center">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-3">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card bg-c-blue text-white">
                                <div class="card-body">
                                    <h6 class="text-white">Total Penggunaan</h6>
                                    <h4 class="text-white" id="totalUsage">0x</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-c-green text-white">
                                <div class="card-body">
                                    <h6 class="text-white">Total Diskon Diberikan</h6>
                                    <h4 class="text-white" id="totalDiskonDiberikan">Rp 0</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-c-yellow text-white">
                                <div class="card-body">
                                    <h6 class="text-white">Total Transaksi</h6>
                                    <h4 class="text-white" id="totalTransaksi">Rp 0</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-c-pink text-white">
                                <div class="card-body">
                                    <h6 class="text-white">Rata-rata Diskon</h6>
                                    <h4 class="text-white" id="avgDiskon">Rp 0</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Use TOKEN and API_BASE_URL from layout
const diskonId = {{ $diskonId }};

function formatRupiah(amount) {
    return 'Rp ' + parseInt(amount).toLocaleString('id-ID');
}

async function loadDetail() {
    try {
        const result = await apiCall(`diskons/${diskonId}`);
        const d = result.data;
        
        // Informasi Diskon
        document.getElementById('diskonNama').innerHTML = d.nama + 
            (d.member_only ? '<br><span class="badge badge-warning mt-1">👑 Member Only</span>' : '');
        
        document.getElementById('diskonTipe').innerHTML = 
            `<span class="badge badge-${d.tipe === 'persentase' ? 'warning' : 'primary'}">${d.tipe}</span>`;
        
        document.getElementById('diskonNilai').textContent = 
            d.tipe === 'persentase' ? d.nilai + '%' : formatRupiah(d.nilai);
        
        document.getElementById('diskonNilaiMember').textContent = 
            d.tipe === 'persentase' ? d.nilai_member + '%' : formatRupiah(d.nilai_member);
        
        document.getElementById('diskonMinimal').textContent = formatRupiah(d.minimal_pembelian);
        
        // Status & Periode
        document.getElementById('diskonActive').innerHTML = d.is_active ? 
            '<span class="badge badge-success">Active</span>' : 
            '<span class="badge badge-secondary">Inactive</span>';
        
        document.getElementById('diskonMemberOnly').innerHTML = d.member_only ? 
            '<span class="badge badge-warning">👑 Yes</span>' : 
            '<span class="badge badge-info">No - Untuk Semua</span>';
        
        const mulai = new Date(d.tanggal_mulai);
        const berakhir = new Date(d.tanggal_berakhir);
        const now = new Date();
        
        document.getElementById('diskonMulai').textContent = mulai.toLocaleString('id-ID');
        document.getElementById('diskonBerakhir').textContent = berakhir.toLocaleString('id-ID');
        
        // Status Periode
        let statusPeriode = '';
        if (!d.is_active) {
            statusPeriode = '<span class="badge badge-secondary">Inactive</span>';
        } else if (now < mulai) {
            statusPeriode = '<span class="badge badge-info">Upcoming</span>';
        } else if (now > berakhir) {
            statusPeriode = '<span class="badge badge-danger">Expired</span>';
        } else {
            statusPeriode = '<span class="badge badge-success">Active Now</span>';
        }
        document.getElementById('diskonStatusPeriode').innerHTML = statusPeriode;
        
        // Riwayat Transaksi
        const transaksis = d.transaksis || [];
        
        if (transaksis.length > 0) {
            document.getElementById('transaksiTable').innerHTML = transaksis.map(t => `
                <tr>
                    <td><a href="/dashboard/admin/transaksi/${t.id}">#${t.nomor_invoice}</a></td>
                    <td>${t.user?.nama || 'N/A'}</td>
                    <td>${formatRupiah(t.total_amount)}</td>
                    <td class="text-success"><strong>${formatRupiah(t.jumlah_diskon)}</strong></td>
                    <td>${formatRupiah(t.total_akhir)}</td>
                    <td>${new Date(t.created_at).toLocaleDateString('id-ID')}</td>
                </tr>
            `).join('');
            
            // Calculate Statistics
            const totalUsage = transaksis.length;
            const totalDiskonDiberikan = transaksis.reduce((sum, t) => sum + parseFloat(t.jumlah_diskon), 0);
            const totalTransaksi = transaksis.reduce((sum, t) => sum + parseFloat(t.total_akhir), 0);
            const avgDiskon = totalDiskonDiberikan / totalUsage;
            
            document.getElementById('totalUsage').textContent = totalUsage + 'x';
            document.getElementById('totalDiskonDiberikan').textContent = formatRupiah(totalDiskonDiberikan);
            document.getElementById('totalTransaksi').textContent = formatRupiah(totalTransaksi);
            document.getElementById('avgDiskon').textContent = formatRupiah(avgDiskon);
        } else {
            document.getElementById('transaksiTable').innerHTML = 
                '<tr><td colspan="6" class="text-center">Belum ada transaksi menggunakan diskon ini</td></tr>';
            
            document.getElementById('totalUsage').textContent = '0x';
            document.getElementById('totalDiskonDiberikan').textContent = 'Rp 0';
            document.getElementById('totalTransaksi').textContent = 'Rp 0';
            document.getElementById('avgDiskon').textContent = 'Rp 0';
        }
        
    } catch (error) {
        console.error('Error:', error);
        showToast('Failed to load detail', 'error');
    }
}

function editDiskon() {
    window.location.href = `/dashboard/admin/diskons/{{ $diskonId }}/edit`;
}

loadDetail();
</script>
@endpush
