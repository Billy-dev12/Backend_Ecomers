@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h5>Add New Kategori</h5>
                <div class="card-header-right">
                    <a href="{{ route('admin.kategoris.index') }}" class="btn btn-sm btn-secondary">
                        <i class="ti-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-block">
                <form id="kategoriForm">
                    <div class="form-group">
                        <label>Nama Kategori *</label>
                        <input type="text" name="nama" class="form-control" required>
                        <small class="form-text text-muted">Slug will be auto-generated</small>
                    </div>
                    
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <div class="checkbox-fade fade-in-primary">
                            <label>
                                <input type="checkbox" name="is_active" value="1" checked>
                                <span class="cr"><i class="cr-icon icofont icofont-ui-check txt-primary"></i></span>
                                <span>Active</span>
                            </label>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="ti-save"></i> Save Kategori
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Use TOKEN and API_BASE_URL from layout
document.getElementById('kategoriForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const data = {
        nama: formData.get('nama'),
        deskripsi: formData.get('deskripsi'),
        is_active: formData.get('is_active') ? true : false
    };
    
    try {
        await apiCall('kategoris', 'POST', data);
        showToast('Kategori created successfully!', 'success');
        setTimeout(() => {
            window.location.href = '{{ route("admin.kategoris.index") }}';
        }, 1000);
    } catch (error) {
        console.error('Error:', error);
        showToast(error.message || 'Failed to create kategori', 'error');
    }
});
</script>
@endpush
