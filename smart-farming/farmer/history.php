<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'farmer') {
    header("Location: ../auth/login.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM predictions WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user']['id']]);
$predictions = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartFarm | History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8faf9; }
        .page-header { background: white; padding: 2rem 0; border-bottom: 1px solid #e9ecef; margin-bottom: 2rem; }
        .table-card { border: none; border-radius: 15px; overflow: hidden; }
        .table thead { background-color: #2d6a4f; color: white; }
        .table th { font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; padding: 15px; }
        .table td { vertical-align: middle; padding: 15px; color: #444; }
        
        .badge-crop { 
            background-color: #d8f3dc; color: #1b4332; 
            padding: 8px 12px; border-radius: 8px; font-weight: 700; 
        }
        .badge-none { 
            background-color: #f8d7da; color: #842029; 
            padding: 8px 12px; border-radius: 8px; font-weight: 600; 
        }
        
        /* Tooltip-like styling for NPK */
        .npk-label { font-size: 0.7rem; color: #999; display: block; margin-bottom: -2px; }
        .val-text { font-weight: 600; color: #2d6a4f; }

        @media (max-width: 768px) {
            .desktop-table { display: none; }
            .mobile-card { 
                background: white; border-radius: 12px; padding: 15px; 
                margin-bottom: 15px; border-left: 5px solid #2d6a4f; 
            }
        }
        @media (min-width: 769px) {
            .mobile-view { display: none; }
        }
    </style>
</head>
<body>

<div class="page-header shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-0 text-dark">Prediction History</h2>
            <p class="text-muted mb-0">Review your past soil analysis results</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-secondary">
            <i class="fas fa-chevron-left me-1"></i> Dashboard
        </a>
    </div>
</div>

<div class="container pb-5">

    <div class="card table-card shadow-sm desktop-table">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th><i class="far fa-calendar-alt me-1"></i> Date</th>
                    <th>pH</th>
                    <th>Temp</th>
                    <th>Rainfall</th>
                    <th>N - P - K</th>
                    <th>Recommended Crop</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($predictions)): ?>
                    <tr><td colspan="6" class="text-center py-5 text-muted">No history found. Start by making a prediction!</td></tr>
                <?php endif; ?>

                <?php foreach($predictions as $row): ?>
                <tr>
                    <td class="small text-muted">
                        <?= date('M d, Y', strtotime($row['created_at'])) ?><br>
                        <span style="font-size: 0.7rem;"><?= date('h:i A', strtotime($row['created_at'])) ?></span>
                    </td>
                    <td><span class="val-text"><?= $row['ph'] ?></span></td>
                    <td><span class="val-text"><?= $row['temp'] ?>°C</span></td>
                    <td><span class="val-text"><?= $row['rainfall'] ?>mm</span></td>
                    <td>
                        <div class="d-flex gap-2">
                            <span><small class="text-muted">N:</small><?= $row['nitrogen'] ?></span>
                            <span><small class="text-muted">P:</small><?= $row['phosphorus'] ?></span>
                            <span><small class="text-muted">K:</small><?= $row['potassium'] ?></span>
                        </div>
                    </td>
                    <td>
                        <?php if($row['result'] != "No suitable crop found"): ?>
                            <span class="badge-crop"><i class="fas fa-leaf me-1"></i> <?= htmlspecialchars($row['result']) ?></span>
                        <?php else: ?>
                            <span class="badge-none">No Match</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="mobile-view">
        <?php foreach($predictions as $row): ?>
        <div class="mobile-card shadow-sm">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="small text-muted"><?= date('M d, Y • h:i A', strtotime($row['created_at'])) ?></span>
                <?php if($row['result'] != "No suitable crop found"): ?>
                    <span class="badge-crop text-uppercase small" style="font-size: 0.65rem;">Match</span>
                <?php endif; ?>
            </div>
            <h5 class="fw-bold text-success mb-3"><?= htmlspecialchars($row['result']) ?></h5>
            <div class="row g-2 text-center">
                <div class="col-4 bg-light p-2 rounded">
                    <span class="npk-label">pH</span><span class="fw-bold"><?= $row['ph'] ?></span>
                </div>
                <div class="col-4 bg-light p-2 rounded">
                    <span class="npk-label">TEMP</span><span class="fw-bold"><?= $row['temp'] ?>°</span>
                </div>
                <div class="col-4 bg-light p-2 rounded">
                    <span class="npk-label">RAIN</span><span class="fw-bold"><?= $row['rainfall'] ?></span>
                </div>
            </div>
            <div class="mt-2 small text-center text-muted border-top pt-2">
                Nitrogen: <b><?= $row['nitrogen'] ?></b> | Phosphorus: <b><?= $row['phosphorus'] ?></b> | Potassium: <b><?= $row['potassium'] ?></b>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>