@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h5>Detail Transaksi <span id="invoiceNumber"></span></h5>
                <div class="card-header-right">
                    <a href="{{ route('admin.transaksi.index') }}" class="btn btn-sm btn-secondary">
                        <i class="ti-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="mb-3">Customer Information</h6>
                        <table class="table table-borderless">
                            <tr><td width="150"><strong>Name:</strong></td><td id="customerName">-</td></tr>
                            <tr><td><strong>Email:</strong></td><td id="customerEmail">-</td></tr>
                            <tr><td><strong>Phone:</strong></td><td id="customerPhone">-</td></tr>
                            <tr><td><strong>Address:</strong></td><td id="customerAddress">-</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="mb-3">Transaction Information</h6>
                        <table class="table table-borderless">
                            <tr><td width="150"><strong>Invoice:</strong></td><td id="transaksiInvoice">-</td></tr>
                            <tr><td><strong>Date:</strong></td><td id="transaksiDate">-</td></tr>
                            <tr><td><strong>Status:</strong></td><td id="transaksiStatus">-</td></tr>
                            <tr><td><strong>Diskon:</strong></td><td id="transaksiDiskon">-</td></tr>
                        </table>
                    </div>
                </div>
                
                <hr>
                
                <h6 class="mb-3">Products</h6>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Seller</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                                <th>Status Pengiriman</th>
                            </tr>
                        </thead>
                        <tbody id="productsTable">
                            <tr><td colspan="6" class="text-center">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
                
                <hr>
                
                <div class="row">
                    <div class="col-md-6 offset-md-6">
                        <table class="table table-borderless">
                            <tr><td><strong>Subtotal:</strong></td><td class="text-right" id="subtotal">-</td></tr>
                            <tr><td><strong>Diskon:</strong></td><td class="text-right text-danger" id="diskonAmount">-</td></tr>
                            <tr><td><strong>Ongkos Kirim:</strong></td><td class="text-right" id="ongkir">-</td></tr>
                            <tr class="border-top"><td><h5>Total:</h5></td><td class="text-right"><h5 id="totalAkhir">-</h5></td></tr>
                        </table>
                    </div>
                </div>
                
                <hr>
                
                <div class="row">
                    <div class="col-md-12">
                        <h6>Update Status</h6>
                        <form id="statusForm" class="form-inline">
                            <select name="status" class="form-control mr-2" required>
                                <option value="">Select Status</option>
                                <option value="pending">Pending</option>
                                <option value="dibayar">Dibayar</option>
                                <option value="dibatalkan">Dibatalkan</option>
                            </select>
                            <button type="submit" class="btn btn-primary">Update Status</button>
                        </form>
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
const transaksiId = {{ $transaksiId }};

function formatRupiah(amount) {
    return 'Rp ' + parseInt(amount).toLocaleString('id-ID');
}

async function loadDetail() {
    try {
        const result = await apiCall(`transaksi/${transaksiId}`);
        const t = result.data;
        
        // Header
        document.getElementById('invoiceNumber').textContent = `#${t.nomor_invoice}`;
        
        // Customer
        document.getElementById('customerName').textContent = t.user?.nama || '-';
        document.getElementById('customerEmail').textContent = t.user?.email || '-';
        document.getElementById('customerPhone').textContent = t.user?.no_hp || '-';
        document.getElementById('customerAddress').textContent = t.alamat_pengiriman || '-';
        
        // Transaction
        document.getElementById('transaksiInvoice').textContent = `#${t.nomor_invoice}`;
        document.getElementById('transaksiDate').textContent = new Date(t.created_at).toLocaleString('id-ID');
        document.getElementById('transaksiStatus').innerHTML = `<span class="badge badge-${
            t.status === 'dibayar' ? 'success' : 
            t.status === 'pending' ? 'warning' : 
            'danger'
        }">${t.status}</span>`;
        document.getElementById('transaksiDiskon').textContent = t.diskon?.nama || 'None';
        
        // Products
        const details = t.detail_transaksis || [];
        document.getElementById('productsTable').innerHTML = details.map(d => `
            <tr>
                <td>${d.produk?.nama || 'N/A'}</td>
                <td>${d.produk?.penjual?.nama || 'N/A'}</td>
                <td>${formatRupiah(d.harga)}</td>
                <td>${d.jumlah}</td>
                <td>${formatRupiah(d.subtotal)}</td>
                <td><span class="badge badge-${
                    d.status_pengiriman === 'selesai' ? 'success' : 
                    d.status_pengiriman === 'dikirim' ? 'primary' : 
                    d.status_pengiriman === 'diproses' ? 'info' : 
                    'warning'
                }">${d.status_pengiriman || 'menunggu'}</span></td>
            </tr>
        `).join('');
        
        // Totals
        document.getElementById('subtotal').textContent = formatRupiah(t.total_amount);
        document.getElementById('diskonAmount').textContent = '-' + formatRupiah(t.jumlah_diskon);
        document.getElementById('ongkir').textContent = formatRupiah(t.ongkos_kirim);
        document.getElementById('totalAkhir').textContent = formatRupiah(t.total_akhir);
        
        // Set current status
        document.querySelector('[name="status"]').value = t.status;
        
    } catch (error) {
        console.error('Error:', error);
        showToast('Failed to load detail', 'error');
    }
}

document.getElementById('statusForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const status = e.target.status.value;
    
    if (!confirm(`Update status to "${status}"?`)) return;
    
    try {
        await apiCall(`transaksi/${transaksiId}/status`, 'PUT', { status });
        showToast('Status updated successfully!', 'success');
        loadDetail();
    } catch (error) {
        showToast(error.message || 'Failed to update status', 'error');
    }
});

loadDetail();
</script>
@endpush
