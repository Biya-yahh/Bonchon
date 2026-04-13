<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Bonchon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
        
        /* Main Content Styles */
        .main-content {
            padding: 20px 30px;
        }
        
        /* Navbar Top */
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
            color: white;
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
        }
        
        /* Stat Cards */
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border: 1px solid #e5e7eb;
            transition: all 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-color: #fecaca;
        }
        
        .stat-title {
            color: #6b7280;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: 800;
            color: #1f2937;
            margin-bottom: 0;
        }
        
        .stat-icon {
            width: 55px;
            height: 55px;
            background: #fef2f2;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .stat-icon i {
            font-size: 28px;
            color: #dc2626;
        }
        
        /* Quick Actions Card */
        .actions-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border: 1px solid #e5e7eb;
        }
        
        .actions-card h5 {
            color: #1f2937;
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 18px;
        }
        
        .btn-danger {
            background: #dc2626;
            border: none;
            padding: 10px 24px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .btn-danger:hover {
            background: #b91c1c;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(220,38,38,0.3);
        }
        
        .btn-secondary {
            background: #4b5563;
            border: none;
            padding: 10px 24px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .btn-secondary:hover {
            background: #374151;
            transform: translateY(-1px);
        }
        
        /* Divider */
        .divider {
            border-top: 1px solid #e5e7eb;
            margin: 20px 0;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
            }
            .main-content {
                padding: 15px;
            }
            .stat-number {
                font-size: 24px;
            }
            .stat-icon {
                width: 45px;
                height: 45px;
            }
            .stat-icon i {
                font-size: 22px;
            }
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
                            <a href="/admin/dashboard" class="active">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li>
                            <a href="/admin/users">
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
                            <i class="fas fa-hand-wave me-2" style="color: #dc2626;"></i>
                            Welcome back, <span>{{ auth()->user()->user_name }}</span>
                        </div>
                        <form action="/logout" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn-logout">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </button>
                        </form>
                    </div>
                    
                    <!-- Statistics Cards -->
                    <div class="row">
                        <div class="col-md-3 mb-4">
                            <div class="stat-card">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="stat-title">Total Users</div>
                                        <h2 class="stat-number">{{ $totalUsers }}</h2>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-4">
                            <div class="stat-card">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="stat-title">Active Users</div>
                                        <h2 class="stat-number">{{ $activeUsers }}</h2>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-user-check"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-4">
                            <div class="stat-card">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="stat-title">Administrators</div>
                                        <h2 class="stat-number">{{ $adminCount }}</h2>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-user-shield"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-3 mb-4">
                            <div class="stat-card">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="stat-title">Suspended Accounts</div>
                                        <h2 class="stat-number">{{ $suspendedCount }}</h2>
                                    </div>
                                    <div class="stat-icon">
                                        <i class="fas fa-user-slash"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="row">
                        <div class="col-12">
                            <div class="actions-card">
                                <h5>
                                    <i class="fas fa-bolt me-2" style="color: #dc2626;"></i>
                                    Quick Actions
                                </h5>
                                <div class="divider"></div>
                                <div class="d-flex gap-3 flex-wrap">
                                    <a href="/admin/users" class="btn btn-danger">
                                        <i class="fas fa-users me-2"></i>Manage Users (CRUD)
                                    </a>
                                    <a href="/menu" class="btn btn-secondary">
                                        <i class="fas fa-utensils me-2"></i>View Menu
                                    </a>
                                    <a href="/" class="btn btn-secondary">
                                        <i class="fas fa-home me-2"></i>Home Page
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Footer -->
                    <div class="footer">
                        <i class="fas fa-drumstick-bite me-2" style="color: #dc2626;"></i>
                        Bonchon Korean Fried Chicken Admin Panel
                        <br>
                        <small>&copy; {{ date('Y') }} Bonchon. All rights reserved.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>