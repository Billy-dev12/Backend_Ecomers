@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h5>Edit Diskon</h5>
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
                                <input type="text" name="nama" id="nama" class="form-control" required>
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
                                <input type="number" name="nilai_member" id="nilaiMember" class="form-control" step="0.01" required>
                                <small class="form-text text-muted" id="nilaiMemberHelp">Enter value</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Minimal Pembelian</label>
                                <input type="number" name="minimal_pembelian" id="minimalPembelian" class="form-control" value="0" step="0.01">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Mulai *</label>
                                <input type="datetime-local" name="tanggal_mulai" id="tanggalMulai" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Berakhir *</label>
                                <input type="datetime-local" name="tanggal_berakhir" id="tanggalBerakhir" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="d-block">
                            <input type="checkbox" name="is_active" id="isActive" value="1">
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
                        <i class="ti-save"></i> Update Diskon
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
const diskonId = {{ $diskonId }};
const nilaiInput = document.getElementById('nilaiRegular');
const memberOnlyCheckbox = document.getElementById('memberOnly');
const tipeSelect = document.getElementById('tipeDiskon');

// Load existing data
async function loadDiskon() {
    try {
        const result = await apiCall(`diskons/${diskonId}`);
        const d = result.data;
        
        // Fill form
        document.getElementById('nama').value = d.nama;
        document.getElementById('tipeDiskon').value = d.tipe;
        document.getElementById('nilaiRegular').value = d.nilai;
        document.getElementById('nilaiMember').value = d.nilai_member;
        document.getElementById('minimalPembelian').value = d.minimal_pembelian;
        
        // Format datetime for input
        const formatDateTime = (date) => {
            const d = new Date(date);
            const pad = (n) => n < 10 ? '0' + n : n;
            return d.getFullYear() + '-' + 
                   pad(d.getMonth() + 1) + '-' + 
                   pad(d.getDate()) + 'T' + 
                   pad(d.getHours()) + ':' + 
                   pad(d.getMinutes());
        };
        
        document.getElementById('tanggalMulai').value = formatDateTime(d.tanggal_mulai);
        document.getElementById('tanggalBerakhir').value = formatDateTime(d.tanggal_berakhir);
        document.getElementById('isActive').checked = d.is_active;
        document.getElementById('memberOnly').checked = d.member_only;
        
        // Trigger member only logic if checked
        if (d.member_only) {
            nilaiInput.value = 0;
            nilaiInput.readOnly = true;
            nilaiInput.style.backgroundColor = '#f4f4f4';
            nilaiInput.removeAttribute('required');
        }
        
        // Update help text based on type
        updateHelpText(d.tipe);
        
    } catch (error) {
        console.error('Error:', error);
        showToast('Failed to load diskon', 'error');
    }
}

function updateHelpText(tipe) {
    const help = document.getElementById('nilaiHelp');
    const helpMember = document.getElementById('nilaiMemberHelp');
    if (tipe === 'persentase') {
        help.textContent = 'Enter percentage (max 90%)';
        helpMember.textContent = 'Enter percentage (max 90%)';
    } else {
        help.textContent = 'Enter amount in Rupiah';
        helpMember.textContent = 'Enter amount in Rupiah';
    }
}

// Update help text berdasarkan tipe diskon
tipeSelect.addEventListener('change', function() {
    updateHelpText(this.value);
});

// Jika member_only dicentang, otomatis set nilai regular = 0
memberOnlyCheckbox.addEventListener('change', function() {
    if (this.checked) {
        nilaiInput.value = 0;
        nilaiInput.readOnly = true;
        nilaiInput.style.backgroundColor = '#f4f4f4';
        nilaiInput.removeAttribute('required');
    } else {
        nilaiInput.readOnly = false;
        nilaiInput.style.backgroundColor = '';
        nilaiInput.setAttribute('required', 'required');
    }
});

document.getElementById('diskonForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = new FormData(e.target);
    const memberOnly = formData.get('member_only') ? true : false;
    
    const data = {
        nama: formData.get('nama'),
        tipe: formData.get('tipe'),
        nilai: memberOnly ? 0 : parseFloat(formData.get('nilai')),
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
        console.log('Sending data:', data);
        await apiCall(`diskons/${diskonId}`, 'PUT', data);
        showToast('Diskon updated successfully!', 'success');
        setTimeout(() => {
            window.location.href = '{{ route("admin.diskons.index") }}';
        }, 1000);
    } catch (error) {
        console.error('Error:', error);
        showToast(error.message || 'Failed to update diskon', 'error');
    }
});

loadDiskon();
</script>
@endpush
