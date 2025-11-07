@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h5>Diskon Management</h5>
                <div class="card-header-right">
                    <a href="{{ route('admin.diskons.create') }}" class="btn btn-sm btn-primary">
                        <i class="ti-plus"></i> Add New Diskon
                    </a>
                </div>
            </div>
            <div class="card-block">
                <!-- Filters -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <select id="statusFilter" class="form-control">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="expired">Expired</option>
                            <option value="upcoming">Upcoming</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select id="typeFilter" class="form-control">
                            <option value="">All Types</option>
                            <option value="persentase">Persentase</option>
                            <option value="fixed">Fixed</option>
                        </select>
                    </div>
                    <div class="col-md-4"></div>
                    <div class="col-md-2">
                        <button onclick="loadDiskons()" class="btn btn-primary btn-block"><i class="ti-search"></i> Filter</button>
                    </div>
                </div>
                
                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Tipe</th>
                                <th>Nilai Regular</th>
                                <th>Nilai Member</th>
                                <th>Min. Pembelian</th>
                                <th>Periode</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="diskonsTable">
                            <tr><td colspan="9" class="text-center">Loading...</td></tr>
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

async function loadDiskons(page = 1) {
    try {
        const status = document.getElementById('statusFilter').value;
        const type = document.getElementById('typeFilter').value;
        
        const params = new URLSearchParams();
        if (status) params.append('status', status);
        if (type) params.append('tipe', type);
        params.append('page', page);
        
        const result = await apiCall(`diskons?${params.toString()}`);
        const diskons = result.data.data || [];
        
        document.getElementById('diskonsTable').innerHTML = diskons.length ? diskons.map(d => {
            const now = new Date();
            const start = new Date(d.tanggal_mulai);
            const end = new Date(d.tanggal_berakhir);
            let statusBadge = '';
            
            if (!d.is_active) {
                statusBadge = '<span class="badge badge-secondary">Inactive</span>';
            } else if (now < start) {
                statusBadge = '<span class="badge badge-info">Upcoming</span>';
            } else if (now > end) {
                statusBadge = '<span class="badge badge-danger">Expired</span>';
            } else {
                statusBadge = '<span class="badge badge-success">Active</span>';
            }
            
            // Badge member only
            const memberBadge = d.member_only ? '<br><span class="badge badge-warning mt-1">👑 Member Only</span>' : '';
            
            return `
                <tr>
                    <td>${d.id}</td>
                    <td>
                        ${d.nama}
                        ${memberBadge}
                    </td>
                    <td><span class="badge badge-${d.tipe === 'persentase' ? 'warning' : 'primary'}">${d.tipe}</span></td>
                    <td>${d.tipe === 'persentase' ? d.nilai + '%' : formatRupiah(d.nilai)}</td>
                    <td>${d.tipe === 'persentase' ? d.nilai_member + '%' : formatRupiah(d.nilai_member)}</td>
                    <td>${formatRupiah(d.minimal_pembelian)}</td>
                    <td>${start.toLocaleDateString('id-ID')} - ${end.toLocaleDateString('id-ID')}</td>
                    <td>${statusBadge}</td>
                    <td>
                        <button onclick="viewDiskon(${d.id})" class="btn btn-sm btn-info" title="View"><i class="ti-eye"></i></button>
                        <button onclick="editDiskon(${d.id})" class="btn btn-sm btn-warning" title="Edit"><i class="ti-pencil"></i></button>
                        <button onclick="deleteDiskon(${d.id})" class="btn btn-sm btn-danger" title="Delete"><i class="ti-trash"></i></button>
                    </td>
                </tr>
            `;
        }).join('') : '<tr><td colspan="9" class="text-center">No diskons found</td></tr>';
        
        // Pagination
        renderPagination(result.data);
    } catch (error) {
        console.error('Error:', error);
        showToast('Failed to load diskons', 'error');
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
            <a class="page-link" href="javascript:loadDiskons(${i})">${i}</a>
        </li>`;
    }
    html += '</ul>';
    document.getElementById('pagination').innerHTML = html;
}

async function deleteDiskon(id) {
    if (!confirm('Delete this diskon?')) return;
    try {
        await apiCall(`diskons/${id}`, 'DELETE');
        showToast('Diskon deleted successfully', 'success');
        loadDiskons();
    } catch (error) {
        showToast('Failed to delete diskon', 'error');
    }
}

function viewDiskon(id) {
    window.location.href = `/dashboard/admin/diskons/${id}`;
}

function editDiskon(id) {
    window.location.href = `/dashboard/admin/diskons/${id}/edit`;
}

loadDiskons();
</script>
@endpush
