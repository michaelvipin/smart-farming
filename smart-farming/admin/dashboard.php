<?php
session_start();
require_once "../config/db.php";
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}
// Placeholder for stats - in a real app, you'd fetch these from DB
$total_users = 150;
$total_crops = 42;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | AgriConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #2c3e50;
            --accent-color: #27ae60;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Inter', sans-serif;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            background: var(--primary-color);
            color: white;
            transition: all 0.3s;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 12px 20px;
            margin: 4px 10px;
            border-radius: 8px;
            display: flex;
            align-items: center;
        }

        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.1);
        }

        .sidebar .nav-link i {
            margin-right: 12px;
            font-size: 1.2rem;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
        }

        .stat-card {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        @media (max-width: 768px) {
            .sidebar { margin-left: calc(-1 * var(--sidebar-width)); }
            .main-content { margin-left: 0; }
            .sidebar.active { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="p-4">
        <h4 class="fw-bold"><i class="bi bi-shield-check me-2"></i>AgriAdmin</h4>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link active" href="#"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a class="nav-link" href="crops.php"><i class="bi bi-tree"></i> Crop Rules</a>
        <a class="nav-link" href="users.php"><i class="bi bi-people"></i> Manage Users</a>
        <hr class="mx-3 bg-secondary">
        <a class="nav-link text-danger mt-auto" href="../auth/logout.php"><i class="bi bi-box-arrow-left"></i> Logout</a>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Admin Dashboard</h2>
            <p class="text-muted">Welcome back, <?php echo $_SESSION['user']['name'] ?? 'Administrator'; ?></p>
        </div>
        <div class="dropdown">
            <button class="btn btn-white shadow-sm border rounded-pill px-3" type="button">
                <i class="bi bi-person-circle me-2"></i> Admin Profile
            </button>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-primary-subtle text-primary">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0">Total Farmers</p>
                        <h3 class="fw-bold mb-0"><?php echo $total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role='farmer'")->fetchColumn(); ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-success-subtle text-success">
                        <i class="bi bi-flower1"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0">Active Crop Rules</p>
                        <h3 class="fw-bold mb-0"><?php echo $total_crops = $pdo->query("SELECT COUNT(*) FROM crop_rules")->fetchColumn(); ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-warning-subtle text-warning">
                        <i class="bi bi-bell-fill"></i>
                    </div>
                    <div class="ms-3">
                        <p class="text-muted mb-0">Pending Alerts</p>
                        <h3 class="fw-bold mb-0"><?php echo $total_predictions = $pdo->query("SELECT COUNT(*) FROM predictions")->fetchColumn(); ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>`    