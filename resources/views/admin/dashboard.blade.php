@extends('layouts.app')

@section('content')
<!-- Row start -->
<div class="row">
    <!-- Card stats -->
    <div class="col-md-6 col-xl-3">
        <div class="card bg-c-blue order-card">
            <div class="card-block">
                <h6 class="m-b-20">Total Users</h6>
                <h2 class="text-right"><i class="ti-user f-left"></i><span id="totalUsers">-</span></h2>
                <p class="m-b-0">All registered users</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="card bg-c-green order-card">
            <div class="card-block">
                <h6 class="m-b-20">Total Diskons</h6>
                <h2 class="text-right"><i class="ti-tag f-left"></i><span id="totalDiskons">-</span></h2>
                <p class="m-b-0">Active & Inactive</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="card bg-c-yellow order-card">
            <div class="card-block">
                <h6 class="m-b-20">Total Kategoris</h6>
                <h2 class="text-right"><i class="ti-view-list-alt f-left"></i><span id="totalKategoris">-</span></h2>
                <p class="m-b-0">Product categories</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="card bg-c-pink order-card">
            <div class="card-block">
                <h6 class="m-b-20">Total Transaksi</h6>
                <h2 class="text-right"><i class="ti-shopping-cart f-left"></i><span id="totalTransaksi">-</span></h2>
                <p class="m-b-0">All transactions</p>
            </div>
        </div>
    </div>
</div>

<!-- Recent Users -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5>Recent Users</h5>
                <div class="card-header-right">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Member</th>
                                <th>Registered</th>
                            </tr>
                        </thead>
                        <tbody id="recentUsers">
                            <tr><td colspan="5" class="text-center">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Transaksi -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5>Recent Transactions</h5>
                <div class="card-header-right">
                    <a href="{{ route('admin.transaksi.index') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody id="recentTransaksi">
                            <tr><td colspan="5" class="text-center">Loading...</td></tr>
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
function formatRupiah(amount) {
    return 'Rp ' + parseInt(amount).toLocaleString('id-ID');
}

async function loadStats() {
    try {
        // Load counts
        const [users, diskons, kategoris, transaksi] = await Promise.all([
            apiCall('users'),
            apiCall('diskons'),
            apiCall('kategoris'),
            apiCall('transaksi')
        ]);
        
        document.getElementById('totalUsers').textContent = users.data.total || users.data.data?.length || 0;
        document.getElementById('totalDiskons').textContent = diskons.data.total || diskons.data.data?.length || 0;
        document.getElementById('totalKategoris').textContent = kategoris.data?.length || 0;
        document.getElementById('totalTransaksi').textContent = transaksi.data.total || 0;
        
        // Recent users
        const usersData = users.data.data || [];
        const recentUsers = usersData.slice(0, 5);
        document.getElementById('recentUsers').innerHTML = recentUsers.length ? recentUsers.map(user => `
            <tr>
                <td>${user.nama}</td>
                <td>${user.email}</td>
                <td><span class="badge badge-${user.peran === 'admin' ? 'danger' : user.peran === 'penjual' ? 'warning' : 'info'}">${user.peran}</span></td>
                <td>${user.is_member ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>'}</td>
                <td>${new Date(user.created_at).toLocaleDateString('id-ID')}</td>
            </tr>
        `).join('') : '<tr><td colspan="5" class="text-center">No users yet</td></tr>';
        
        // Recent transaksi
        const transaksiData = transaksi.data.data || [];
        const recentTransaksi = transaksiData.slice(0, 5);
        document.getElementById('recentTransaksi').innerHTML = recentTransaksi.length ? recentTransaksi.map(t => `
            <tr>
                <td><a href="/dashboard/admin/transaksi/${t.id}">#${t.nomor_invoice}</a></td>
                <td>${t.user?.nama || 'N/A'}</td>
                <td>${formatRupiah(t.total_akhir)}</td>
                <td><span class="badge badge-${t.status === 'dibayar' ? 'success' : t.status === 'pending' ? 'warning' : 'danger'}">${t.status}</span></td>
                <td>${new Date(t.created_at).toLocaleDateString('id-ID')}</td>
            </tr>
        `).join('') : '<tr><td colspan="5" class="text-center">No transactions yet</td></tr>';
        
    } catch (error) {
        console.error('Error loading stats:', error);
        showToast('Failed to load dashboard data', 'error');
    }
}

loadStats();
</script>
@endpush
