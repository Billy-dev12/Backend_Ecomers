@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h5>Add New Diskon</h5>
                <div class="card-header-right">
                    <a href="{{ route('admin.diskons.index') }}" class="btn btn-sm btn-secondary">
                        <i class="ti-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-block">
                <form id="diskonForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Diskon *</label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tipe *</label>
                                <select name="tipe" id="tipeDiskon" class="form-control" required>
                                    <option value="">Select Type</option>
                                    <option value="persentase">Persentase</option>
                                    <option value="fixed">Fixed Amount</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Nilai Regular *</label>
                                <input type="number" name="nilai" id="nilaiRegular" class="form-control" step="0.01" required>
                                <small class="form-text text-muted" id="nilaiHelp">Enter value</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Nilai Member *</label>
                                <input type="number" name="nilai_member" class="form-control" step="0.01" required>
                                <small class="form-text text-muted" id="nilaiMemberHelp">Enter value</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Minimal Pembelian</label>
                                <input type="number" name="minimal_pembelian" class="form-control" value="0" step="0.01">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Mulai *</label>
                                <input type="datetime-local" name="tanggal_mulai" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Berakhir *</label>
                                <input type="datetime-local" name="tanggal_berakhir" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="d-block">
                            <input type="checkbox" name="is_active" value="1" checked>
                            <span class="ml-2">Active</span>
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label class="d-block">
                            <input type="checkbox" name="member_only" id="memberOnly" value="1">
                            <span class="ml-2">👑 Member Only (Khusus Member)</span>
                        </label>
                        <small class="form-text text-muted">Jika dicentang, hanya member yang bisa menggunakan diskon ini dan nilai regular akan otomatis 0</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="ti-save"></i> Save Diskon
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
const nilaiInput = document.getElementById('nilaiRegular');
const memberOnlyCheckbox = document.getElementById('memberOnly');
const tipeSelect = document.getElementById('tipeDiskon');

// Update help text berdasarkan tipe diskon
tipeSelect.addEventListener('change', function() {
    const help = document.getElementById('nilaiHelp');
    const helpMember = document.getElementById('nilaiMemberHelp');
    if (this.value === 'persentase') {
        help.textContent = 'Enter percentage (max 90%)';
        helpMember.textContent = 'Enter percentage (max 90%)';
    } else {
        help.textContent = 'Enter amount in Rupiah';
        helpMember.textContent = 'Enter amount in Rupiah';
    }
});

// Jika member_only dicentang, otomatis set nilai regular = 0 dan disable required
memberOnlyCheckbox.addEventListener('change', function() {
    if (this.checked) {
        nilaiInput.value = 0;
        nilaiInput.readOnly = true;
        nilaiInput.style.backgroundColor = '#f4f4f4';
        nilaiInput.removeAttribute('required');
        document.querySelector('label[for="nilaiRegular"]') || 
            nilaiInput.previousElementSibling.innerHTML = 'Nilai Regular <small class="text-muted">(Auto 0 - Member Only)</small>';
    } else {
        nilaiInput.value = '';
        nilaiInput.readOnly = false;
        nilaiInput.style.backgroundColor = '';
        nilaiInput.setAttribute('required', 'required');
        document.querySelector('label[for="nilaiRegular"]') || 
            nilaiInput.previousElementSibling.innerHTML = 'Nilai Regular *';
    }
});

document.getElementById('diskonForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const memberOnly = formData.get('member_only') ? true : false;
    
    const data = {
        nama: formData.get('nama'),
        tipe: formData.get('tipe'),
        nilai: memberOnly ? 0 : parseFloat(formData.get('nilai')), // Force 0 jika member_only
        nilai_member: parseFloat(formData.get('nilai_member')),
        minimal_pembelian: parseFloat(formData.get('minimal_pembelian')) || 0,
        tanggal_mulai: formData.get('tanggal_mulai'),
        tanggal_berakhir: formData.get('tanggal_berakhir'),
        is_active: formData.get('is_active') ? true : false,
        member_only: memberOnly,
    };
    
    // Validasi tambahan
    if (!memberOnly && (!data.nilai || data.nilai < 0)) {
        showToast('Nilai regular harus diisi untuk diskon non-member!', 'error');
        return;
    }
    
    if (!data.nilai_member || data.nilai_member < 0) {
        showToast('Nilai member harus diisi!', 'error');
        return;
    }
    
    try {
        console.log('Sending data:', data); // Debug
        await apiCall('diskons', 'POST', data);
        showToast('Diskon created successfully!', 'success');
        setTimeout(() => {
            window.location.href = '{{ route("admin.diskons.index") }}';
        }, 1000);
    } catch (error) {
        console.error('Error:', error);
        showToast(error.message || 'Failed to create diskon', 'error');
    }
});
</script>
@endpush
