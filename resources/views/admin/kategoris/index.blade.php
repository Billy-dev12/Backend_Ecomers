@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h5>Kategori Management</h5>
                <div class="card-header-right">
                    <a href="{{ route('admin.kategoris.create') }}" class="btn btn-sm btn-primary">
                        <i class="ti-plus"></i> Add New Kategori
                    </a>
                </div>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Slug</th>
                                <th>Deskripsi</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="kategorisTable">
                            <tr><td colspan="6" class="text-center">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Use TOKEN and API_BASE_URL from layout
async function loadKategoris() {
    try {
        const result = await apiCall('kategoris');
        const kategoris = result.data || [];
        
        document.getElementById('kategorisTable').innerHTML = kategoris.length ? kategoris.map(k => `
            <tr>
                <td>${k.id}</td>
                <td>${k.nama}</td>
                <td><code>${k.slug}</code></td>
                <td>${k.deskripsi || '-'}</td>
                <td>
                    ${k.is_active ? 
                        '<span class="badge badge-success">Active</span>' : 
                        '<span class="badge badge-secondary">Inactive</span>'
                    }
                </td>
                <td>
                    <button onclick="editKategori(${k.id})" class="btn btn-sm btn-warning"><i class="ti-pencil"></i></button>
                    <button onclick="deleteKategori(${k.id})" class="btn btn-sm btn-danger"><i class="ti-trash"></i></button>
                </td>
            </tr>
        `).join('') : '<tr><td colspan="6" class="text-center">No kategoris found</td></tr>';
    } catch (error) {
        console.error('Error:', error);
        showToast('Failed to load kategoris', 'error');
    }
}

async function deleteKategori(id) {
    if (!confirm('Delete this kategori?')) return;
    try {
        await apiCall(`kategoris/${id}`, 'DELETE');
        showToast('Kategori deleted successfully', 'success');
        loadKategoris();
    } catch (error) {
        showToast('Failed to delete kategori', 'error');
    }
}

function editKategori(id) {
    window.location.href = `/dashboard/admin/kategoris/${id}/edit`;
}

loadKategoris();
</script>
@endpush
