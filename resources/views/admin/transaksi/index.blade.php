@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h5>Transaksi Management</h5>
            </div>
            <div class="card-block">
                <!-- Filters -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <select id="statusFilter" class="form-control">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="dibayar">Dibayar</option>
                            <option value="dibatalkan">Dibatalkan</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="date" id="tanggalMulai" class="form-control" placeholder="Tanggal Mulai">
                    </div>
                    <div class="col-md-3">
                        <input type="date" id="tanggalAkhir" class="form-control" placeholder="Tanggal Akhir">
                    </div>
                    <div class="col-md-3">
                        <button onclick="loadTransaksi()" class="btn btn-primary btn-block"><i class="ti-search"></i> Filter</button>
                    </div>
                </div>
                
                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Diskon</th>
                                <th>Total Akhir</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="transaksiTable">
                            <tr><td colspan="8" class="text-center">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
                
                <div id="pagination" class="mt-3"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Use TOKEN and API_BASE_URL from layout
function formatRupiah(amount) {
    return 'Rp ' + parseInt(amount).toLocaleString('id-ID');
}

async function loadTransaksi(page = 1) {
    try {
        const status = document.getElementById('statusFilter').value;
        const tanggalMulai = document.getElementById('tanggalMulai').value;
        const tanggalAkhir = document.getElementById('tanggalAkhir').value;
        
        const params = new URLSearchParams();
        if (status) params.append('status', status);
        if (tanggalMulai) params.append('tanggal_mulai', tanggalMulai);
        if (tanggalAkhir) params.append('tanggal_akhir', tanggalAkhir);
        params.append('page', page);
        
        const result = await apiCall(`transaksi?${params.toString()}`);
        const transaksi = result.data.data || [];
        
        document.getElementById('transaksiTable').innerHTML = transaksi.length ? transaksi.map(t => `
            <tr>
                <td><a href="/admin/transaksi/${t.id}"><strong>#${t.nomor_invoice}</strong></a></td>
                <td>${t.user?.nama || 'N/A'}</td>
                <td>${formatRupiah(t.total_amount)}</td>
                <td>${formatRupiah(t.jumlah_diskon)}</td>
                <td><strong>${formatRupiah(t.total_akhir)}</strong></td>
                <td>
                    <span class="badge badge-${
                        t.status === 'dibayar' ? 'success' : 
                        t.status === 'pending' ? 'warning' : 
                        'danger'
                    }">${t.status}</span>
                </td>
                <td>${new Date(t.created_at).toLocaleDateString('id-ID')}</td>
                <td>
                    <button onclick="viewDetail(${t.id})" class="btn btn-sm btn-info"><i class="ti-eye"></i></button>
                    <button onclick="updateStatus(${t.id})" class="btn btn-sm btn-warning"><i class="ti-pencil"></i></button>
                </td>
            </tr>
        `).join('') : '<tr><td colspan="8" class="text-center">No transaksi found</td></tr>';
        
        renderPagination(result.data);
    } catch (error) {
        console.error('Error:', error);
        showToast('Failed to load transaksi', 'error');
    }
}

function renderPagination(data) {
    if (!data.last_page || data.last_page === 1) {
        document.getElementById('pagination').innerHTML = '';
        return;
    }
    
    let html = '<ul class="pagination">';
    for (let i = 1; i <= data.last_page; i++) {
        html += `<li class="page-item ${i === data.current_page ? 'active' : ''}">
            <a class="page-link" href="javascript:loadTransaksi(${i})">${i}</a>
        </li>`;
    }
    html += '</ul>';
    document.getElementById('pagination').innerHTML = html;
}

function viewDetail(id) {
    window.location.href = `/dashboard/admin/transaksi/${id}`;
}

async function updateStatus(id) {
    const newStatus = prompt('Enter new status (pending/dibayar/dibatalkan):');
    if (!newStatus || !['pending', 'dibayar', 'dibatalkan'].includes(newStatus)) {
        showToast('Invalid status!', 'error');
        return;
    }
    
    try {
        await apiCall(`transaksi/${id}/status`, 'PUT', { status: newStatus });
        showToast('Status updated successfully!', 'success');
        loadTransaksi();
    } catch (error) {
        showToast('Failed to update status', 'error');
    }
}

loadTransaksi();
</script>
@endpush
