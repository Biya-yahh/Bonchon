<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Bonchon Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Sidebar Styles */
        .sidebar {
            background: #ffffff;
            min-height: 100vh;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            border-right: 1px solid #e5e7eb;
        }
        
        .sidebar-brand {
            background: #dc2626;
            color: white;
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #fecaca;
        }
        
        .sidebar-brand img {
            width: 50px;
            height: 50px;
            object-fit: contain;
            margin-bottom: 10px;
        }
        
        .sidebar-brand h3 {
            font-size: 20px;
            font-weight: 700;
            margin: 0;
            color: white;
        }
        
        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin-top: 20px;
        }
        
        .sidebar-nav li a {
            display: flex;
            align-items: center;
            padding: 12px 25px;
            color: #4b5563;
            text-decoration: none;
            transition: all 0.3s;
            font-weight: 500;
            gap: 12px;
        }
        
        .sidebar-nav li a i {
            width: 24px;
            font-size: 18px;
        }
        
        .sidebar-nav li a:hover {
            background: #fef2f2;
            color: #dc2626;
            border-left: 3px solid #dc2626;
        }
        
        .sidebar-nav li a.active {
            background: #fef2f2;
            color: #dc2626;
            border-left: 3px solid #dc2626;
        }
        
        /* Main Content */
        .main-content {
            padding: 20px 30px;
        }
        
        /* Top Navbar */
        .navbar-top {
            background: white;
            padding: 15px 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border: 1px solid #e5e7eb;
        }
        
        .welcome-text {
            color: #1f2937;
            font-size: 18px;
            font-weight: 600;
        }
        
        .welcome-text span {
            color: #dc2626;
            font-weight: 700;
        }
        
        .btn-logout {
            background: #dc2626;
            color: white !important;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-logout:hover {
            background: #b91c1c;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(220,38,38,0.3);
            color: white !important;
        }
        
        /* User Table Card */
        .user-table {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border: 1px solid #e5e7eb;
        }
        
        .section-title {
            color: #1f2937;
            font-weight: 700;
            font-size: 18px;
            margin: 0;
        }
        
        .btn-add {
            background: #dc2626;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            color: white !important;
        }
        
        .btn-add:hover {
            background: #b91c1c;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(220,38,38,0.3);
            color: white !important;
        }
        
        /* Search Bar */
        .search-box {
            position: relative;
            margin-bottom: 25px;
        }
        
        .search-box input {
            height: 45px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            padding-left: 45px;
            transition: all 0.3s;
        }
        
        .search-box input:focus {
            border-color: #dc2626;
            box-shadow: 0 0 0 0.2rem rgba(220,38,38,0.25);
        }
        
        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 18px;
        }
        
        .btn-search {
            background: #dc2626;
            border: none;
            border-radius: 8px;
            padding: 10px 25px;
            font-weight: 600;
            color: white !important;
        }
        
        .btn-search:hover {
            background: #b91c1c;
            color: white !important;
        }
        
        /* Table Styles */
        .table {
            margin-bottom: 0;
        }
        
        .table thead th {
            background: #f8f9fa;
            color: #4b5563;
            font-weight: 600;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 15px;
            border-bottom: 2px solid #e5e7eb;
        }
        
        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            color: #1f2937;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .table tbody tr:hover {
            background: #fef2f2;
        }
        
        /* Status Badges */
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        
        .status-active { 
            background: #d1fae5; 
            color: #065f46; 
        }
        
        .status-inactive { 
            background: #fee2e2; 
            color: #991b1b; 
        }
        
        .status-suspended { 
            background: #fed7aa; 
            color: #92400e; 
        }
        
        .status-admin { 
            background: #dbeafe; 
            color: #1e40af; 
        }
        
        /* Action Buttons */
        .btn-edit {
            background: #f59e0b;
            border: none;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            margin-right: 5px;
            color: white !important;
        }
        
        .btn-edit:hover {
            background: #d97706;
            color: white !important;
        }
        
        .btn-delete {
            background: #dc2626;
            border: none;
            padding: 5px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            color: white !important;
        }
        
        .btn-delete:hover {
            background: #b91c1c;
            color: white !important;
        }
        
        /* Pagination */
        .pagination {
            margin-top: 25px;
            margin-bottom: 0;
        }
        
        .pagination .page-link {
            color: #dc2626;
            border-radius: 8px;
            margin: 0 3px;
        }
        
        .pagination .page-item.active .page-link {
            background: #dc2626;
            border-color: #dc2626;
            color: white;
        }
        
        .pagination .page-link:hover {
            color: #b91c1c;
        }
        
        /* Modal Styles */
        .modal-content {
            border-radius: 12px;
            border: none;
        }
        
        .modal-header {
            background: #dc2626;
            color: white;
            border-radius: 12px 12px 0 0;
            padding: 20px;
        }
        
        .modal-header .btn-close {
            background: white;
            opacity: 1;
        }
        
        .modal-header .modal-title {
            color: white;
        }
        
        .modal-body {
            padding: 25px;
        }
        
        .modal-footer {
            padding: 20px;
            border-top: 1px solid #e5e7eb;
        }
        
        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }
        
        .form-control {
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            padding: 10px 15px;
            transition: all 0.3s;
        }
        
        .form-control:focus {
            border-color: #dc2626;
            box-shadow: 0 0 0 0.2rem rgba(220,38,38,0.25);
        }
        
        .btn-cancel {
            background: #9ca3af;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
        }
        
        .btn-cancel:hover {
            background: #6b7280;
            color: white;
        }
        
        .btn-save {
            background: #dc2626;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 500;
            color: white !important;
        }
        
        .btn-save:hover {
            background: #b91c1c;
            color: white !important;
        }
        
        /* Footer */
        .footer {
            background: white;
            padding: 15px 25px;
            border-radius: 12px;
            margin-top: 25px;
            text-align: center;
            border: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 14px;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        
        .empty-state i {
            font-size: 64px;
            color: #dc2626;
            margin-bottom: 20px;
        }
        
        .empty-state h4 {
            color: #374151;
            margin-bottom: 10px;
        }
        
        .empty-state p {
            color: #6b7280;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
            }
            .main-content {
                padding: 15px;
            }
            .user-table {
                padding: 15px;
            }
            .table-responsive {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar">
                    <div class="sidebar-brand">
                        <img src="{{ asset('src/images/logo.png') }}" alt="Bonchon Logo">
                        <h3>Bonchon Admin</h3>
                    </div>
                    <ul class="sidebar-nav">
                        <li>
                            <a href="/admin/dashboard">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="/admin/users" class="active">
                                <i class="fas fa-users"></i>
                                <span>Manage Users</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="main-content">
                    <!-- Top Navbar -->
                    <div class="navbar-top d-flex justify-content-between align-items-center">
                        <div class="welcome-text">
                            <i class="fas fa-users me-2" style="color: #dc2626;"></i>
                            User Management
                        </div>
                        <div>
                            <span class="me-3">
                                <i class="fas fa-user-circle me-1" style="color: #dc2626;"></i>
                                <strong>{{ auth()->user()->user_name }}</strong>
                            </span>
                            <form action="/logout" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn-logout">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <!-- User Table Card -->
                    <div class="user-table">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="section-title">
                                <i class="fas fa-list me-2" style="color: #dc2626;"></i>
                                User List
                            </h5>
                            <button class="btn btn-add" onclick="showCreateModal()">
                                <i class="fas fa-plus me-2"></i>Add New User
                            </button>
                        </div>
                        
                        <!-- Search Form -->
                        <form method="GET" action="/admin/users/search" class="search-box">
                            <div class="row g-2">
                                <div class="col-md-8">
                                    <i class="fas fa-search"></i>
                                    <input type="text" name="search" class="form-control" placeholder="Search by username or ID..." value="{{ request('search') }}">
                                </div>
                                <div class="col-md-4">
                                    <button class="btn btn-search w-100" type="submit">
                                        <i class="fas fa-search me-2"></i>Search
                                    </button>
                                </div>
                            </div>
                        </form>
                        
                        <!-- Users Table -->
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Username</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($users as $user)
                                    <tr>
                                        <td><strong>#{{ $user->user_id }}</strong></td>
                                        <td>
                                            <i class="fas fa-user-circle me-2" style="color: #dc2626;"></i>
                                            {{ $user->user_name }}
                                        </td>
                                        <td>
                                            <span class="status-badge status-{{ $user->status }}">
                                                <i class="fas 
                                                    @if($user->status == 'active') fa-check-circle
                                                    @elseif($user->status == 'inactive') fa-circle
                                                    @elseif($user->status == 'suspended') fa-ban
                                                    @else fa-shield-alt
                                                    @endif me-1"></i>
                                                {{ ucfirst($user->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-edit" onclick="editUser({{ $user->user_id }}, '{{ $user->user_name }}', '{{ $user->status }}')">
                                                <i class="fas fa-edit me-1"></i>Edit
                                            </button>
                                            @if($user->user_id !== auth()->user()->user_id)
                                            <button class="btn btn-delete" onclick="deleteUser({{ $user->user_id }})">
                                                <i class="fas fa-trash me-1"></i>Delete
                                            </button>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4">
                                            <div class="empty-state">
                                                <i class="fas fa-users-slash"></i>
                                                <h4>No Users Found</h4>
                                                <p>Click "Add New User" to create your first user.</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                             </table>
                        </div>
                        
                        <!-- Pagination -->
                        @if(isset($users) && $users->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $users->links() }}
                        </div>
                        @endif
                    </div>
                    
                    <!-- Footer -->
                    <div class="footer">
                        <i class="fas fa-drumstick-bite me-2" style="color: #dc2626;"></i>
                        Bonchon Korean Fried Chicken Admin Panel - User Management
                        <br>
                        <small>&copy; {{ date('Y') }} Bonchon. All rights reserved.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- User Modal -->
    <div class="modal fade" id="userModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">
                        <i class="fas fa-user-plus me-2"></i>Add New User
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="userForm">
                        @csrf
                        <input type="hidden" id="user_id" name="user_id">
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-user me-1"></i>Username
                            </label>
                            <input type="text" class="form-control" id="user_name" name="user_name" placeholder="Enter username" required>
                        </div>
                        <div class="mb-3" id="passwordField">
                            <label class="form-label">
                                <i class="fas fa-lock me-1"></i>Password
                            </label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter password">
                            <small class="text-muted">Leave blank to keep current password (for updates)</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-tag me-1"></i>Status
                            </label>
                            <select class="form-control" id="status" name="status" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="suspended">Suspended</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Cancel
                    </button>
                    <button type="button" class="btn-save" onclick="saveUser()">
                        <i class="fas fa-save me-2"></i>Save User
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let userModal;
        
        document.addEventListener('DOMContentLoaded', function() {
            userModal = new bootstrap.Modal(document.getElementById('userModal'));
        });
        
        function showCreateModal() {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-plus me-2"></i>Add New User';
            document.getElementById('userForm').reset();
            document.getElementById('user_id').value = '';
            document.getElementById('password').required = true;
            document.getElementById('passwordField').style.display = 'block';
            userModal.show();
        }
        
        function editUser(id, username, status) {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Edit User';
            document.getElementById('user_id').value = id;
            document.getElementById('user_name').value = username;
            document.getElementById('status').value = status;
            document.getElementById('password').required = false;
            document.getElementById('passwordField').style.display = 'block';
            userModal.show();
        }
        
        async function saveUser() {
            const id = document.getElementById('user_id').value;
            const user_name = document.getElementById('user_name').value;
            const password = document.getElementById('password').value;
            const status = document.getElementById('status').value;
            
            if (!user_name) {
                alert('Please enter username');
                return;
            }
            
            const data = { user_name, status };
            if (password) data.password = password;
            
            const url = id ? `/admin/users/${id}` : '/admin/users';
            const method = id ? 'PUT' : 'POST';
            
            // Show loading state on button
            const saveBtn = document.querySelector('.btn-save');
            const originalText = saveBtn.innerHTML;
            saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
            saveBtn.disabled = true;
            
            try {
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    userModal.hide();
                    location.reload();
                } else {
                    let errorMsg = '';
                    if (result.errors) {
                        errorMsg = Object.values(result.errors).flat().join('\n');
                    } else {
                        errorMsg = result.message || 'Operation failed';
                    }
                    alert(errorMsg);
                    saveBtn.innerHTML = originalText;
                    saveBtn.disabled = false;
                }
            } catch (error) {
                console.error('Error:', error);
                alert('An error occurred');
                saveBtn.innerHTML = originalText;
                saveBtn.disabled = false;
            }
        }
        
        async function deleteUser(id) {
            if (confirm('⚠️ Are you sure you want to delete this user? This action cannot be undone.')) {
                try {
                    const response = await fetch(`/admin/users/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        location.reload();
                    } else {
                        alert(result.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('An error occurred');
                }
            }
        }
    </script>
</body>
</html>