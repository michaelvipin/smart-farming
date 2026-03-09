<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Logic for Insert and Delete remains the same...
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_crop'])) {
    $stmt = $pdo->prepare("INSERT INTO crop_rules 
    (crop_name, min_ph, max_ph, min_temp, max_temp, min_rainfall, max_rainfall, min_n, max_n, min_p, max_p, min_k, max_k)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->execute([
        $_POST['crop_name'], $_POST['min_ph'], $_POST['max_ph'], 
        $_POST['min_temp'], $_POST['max_temp'], $_POST['min_rainfall'], 
        $_POST['max_rainfall'], $_POST['min_n'], $_POST['max_n'], 
        $_POST['min_p'], $_POST['max_p'], $_POST['min_k'], $_POST['max_k']
    ]);
    header("Location: crops.php?success=1");
    exit();
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM crop_rules WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: crops.php?deleted=1");
    exit();
}

$crops = $pdo->query("SELECT * FROM crop_rules")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Crops | AgriConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --sidebar-width: 260px; --primary-dark: #2c3e50; }
        body { background-color: #f8f9fa; font-family: 'Inter', sans-serif; }
        
        .sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; background: var(--primary-dark); color: white; }
        .sidebar .nav-link { color: rgba(255,255,255,0.7); padding: 12px 20px; margin: 4px 10px; border-radius: 8px; display: flex; align-items: center; text-decoration: none; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: white; background: rgba(255,255,255,0.1); }
        .sidebar .nav-link i { margin-right: 12px; }

        .main-content { margin-left: var(--sidebar-width); padding: 30px; }
        .card { border: none; border-radius: 15px; }
        .table thead { background-color: #f1f3f5; }
        
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="p-4"><h4 class="fw-bold"><i class="bi bi-shield-check me-2"></i>AgriAdmin</h4></div>
    <nav class="nav flex-column">
        <a class="nav-link" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a class="nav-link active" href="crops.php"><i class="bi bi-tree"></i> Crop Rules</a>
        <a class="nav-link" href="users.php"><i class="bi bi-people"></i> Manage Users</a>
        <hr class="mx-3 bg-secondary">
        <a class="nav-link text-danger" href="../auth/logout.php"><i class="bi bi-box-arrow-left"></i> Logout</a>
    </nav>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Crop Management</h2>
            <p class="text-muted">Configure environmental thresholds for crop recommendations</p>
        </div>
        <button type="button" class="btn btn-success rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addCropModal">
            <i class="bi bi-plus-lg me-2"></i> Add New Crop
        </button>
    </div>

    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            New crop rule added successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Crop Name</th>
                            <th>pH Range</th>
                            <th>Temp (°C)</th>
                            <th>Rainfall (mm)</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($crops as $crop): ?>
                        <tr>
                            <td class="ps-4 text-muted">#<?= $crop['id'] ?></td>
                            <td><span class="fw-bold text-dark"><?= $crop['crop_name'] ?></span></td>
                            <td><?= $crop['min_ph'] ?> - <?= $crop['max_ph'] ?></td>
                            <td><?= $crop['min_temp'] ?> - <?= $crop['max_temp'] ?></td>
                            <td><?= $crop['min_rainfall'] ?> - <?= $crop['max_rainfall'] ?></td>
                            <td class="text-center">
                                <a href="?delete=<?= $crop['id'] ?>" class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirm('Are you sure you want to delete this rule?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addCropModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Add New Crop Rule</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Crop Name</label>
                        <input type="text" name="crop_name" class="form-control" placeholder="e.g. Wheat" required>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small">Soil pH (Min - Max)</label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="min_ph" class="form-control" placeholder="Min" required>
                                <input type="number" step="0.1" name="max_ph" class="form-control" placeholder="Max" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Temperature (Min - Max °C)</label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="min_temp" class="form-control" placeholder="Min" required>
                                <input type="number" step="0.1" name="max_temp" class="form-control" placeholder="Max" required>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small">Rainfall (Min - Max mm)</label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="min_rainfall" class="form-control" placeholder="Min" required>
                                <input type="number" step="0.1" name="max_rainfall" class="form-control" placeholder="Max" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Nitrogen (N) Range</label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="min_n" class="form-control" placeholder="Min" required>
                                <input type="number" step="0.1" name="max_n" class="form-control" placeholder="Max" required>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small">Phosphorus (P) Range</label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="min_p" class="form-control" placeholder="Min" required>
                                <input type="number" step="0.1" name="max_p" class="form-control" placeholder="Max" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small">Potassium (K) Range</label>
                            <div class="input-group">
                                <input type="number" step="0.1" name="min_k" class="form-control" placeholder="Min" required>
                                <input type="number" step="0.1" name="max_k" class="form-control" placeholder="Max" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_crop" class="btn btn-success px-4">Save Crop Rule</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>