@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h5>User Management</h5>
                <div class="card-header-right">
                    <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-primary">
                        <i class="ti-plus"></i> Add New User
                    </a>
                </div>
            </div>
            <div class="card-block">
                <!-- Filters -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <select id="roleFilter" class="form-control">
                            <option value="">All Roles</option>
                            <option value="pembeli">Pembeli</option>
                            <option value="penjual">Penjual</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select id="memberFilter" class="form-control">
                            <option value="">All Users</option>
                            <option value="1">Member Only</option>
                            <option value="0">Non-Member</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="text" id="searchInput" class="form-control" placeholder="Search by name or email...">
                    </div>
                    <div class="col-md-2">
                        <button onclick="loadUsers()" class="btn btn-primary btn-block"><i class="ti-search"></i> Filter</button>
                    </div>
                </div>
                
                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Member</th>
                                <th>Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="usersTable">
                            <tr><td colspan="8" class="text-center">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div id="pagination" class="mt-3"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Use TOKEN and API_BASE_URL from layout
async function loadUsers(page = 1) {
    try {
        const role = document.getElementById('roleFilter').value;
        const member = document.getElementById('memberFilter').value;
        const search = document.getElementById('searchInput').value;
        
        const params = new URLSearchParams();
        if (role) params.append('role', role);
        if (member) params.append('is_member', member);
        if (search) params.append('search', search);
        params.append('page', page);
        
        const result = await apiCall(`users?${params.toString()}`);
        const users = result.data.data || [];
        
        document.getElementById('usersTable').innerHTML = users.length ? users.map(user => `
            <tr>
                <td>${user.id}</td>
                <td>${user.nama}</td>
                <td>${user.email}</td>
                <td>${user.no_hp || '-'}</td>
                <td><span class="badge badge-${user.peran === 'admin' ? 'danger' : user.peran === 'penjual' ? 'warning' : 'info'}">${user.peran}</span></td>
                <td>
                    ${user.is_member ? 
                        '<span class="badge badge-success">Member</span>' : 
                        `<button class="btn btn-sm btn-outline-primary" onclick="makeMember(${user.id})">Make Member</button>`
                    }
                </td>
                <td>${new Date(user.created_at).toLocaleDateString('id-ID')}</td>
                <td>
                    <a href="/dashboard/admin/users/${user.id}/edit" class="btn btn-sm btn-warning"><i class="ti-pencil"></i></a>
                    <button onclick="deleteUser(${user.id})" class="btn btn-sm btn-danger"><i class="ti-trash"></i></button>
                </td>
            </tr>
        `).join('') : '<tr><td colspan="8" class="text-center">No users found</td></tr>';
        
        // Pagination
        renderPagination(result.data);
    } catch (error) {
        console.error('Error:', error);
        alert('Failed to load users');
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
            <a class="page-link" href="javascript:loadUsers(${i})">${i}</a>
        </li>`;
    }
    html += '</ul>';
    document.getElementById('pagination').innerHTML = html;
}

async function makeMember(id) {
    if (!confirm('Make this user a member?')) return;
    try {
        await apiCall(`users/${id}/make-member`, 'POST');
        showToast('User is now a member!', 'success');
        loadUsers();
    } catch (error) {
        showToast('Failed to make member', 'error');
    }
}

async function deleteUser(id) {
    if (!confirm('Delete this user? This action cannot be undone!')) return;
    try {
        await apiCall(`users/${id}`, 'DELETE');
        showToast('User deleted successfully', 'success');
        loadUsers();
    } catch (error) {
        showToast('Failed to delete user', 'error');
    }
}

loadUsers();
</script>
@endpush
