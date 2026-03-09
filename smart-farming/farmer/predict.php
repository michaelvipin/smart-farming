<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'farmer') {
    header("Location: ../auth/login.php");
    exit();
}

$result = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ph = $_POST['ph'];
    $temp = $_POST['temp'];
    $rainfall = $_POST['rainfall'];
    $n = $_POST['nitrogen'];
    $p = $_POST['phosphorus'];
    $k = $_POST['potassium'];

    $stmt = $pdo->prepare("
        SELECT crop_name FROM crop_rules 
        WHERE :ph BETWEEN min_ph AND max_ph 
        AND :temp BETWEEN min_temp AND max_temp 
        AND :rainfall BETWEEN min_rainfall AND max_rainfall 
        AND :n BETWEEN min_n AND max_n 
        AND :p BETWEEN min_p AND max_p 
        AND :k BETWEEN min_k AND max_k 
        LIMIT 1
    ");

    $stmt->execute([
        ':ph' => $ph, ':temp' => $temp, ':rainfall' => $rainfall,
        ':n' => $n, ':p' => $p, ':k' => $k
    ]);

    $result = $stmt->fetchColumn();
    $display_result = $result ? $result : "No suitable crop found for these parameters.";

    // Save prediction
    $save = $pdo->prepare("INSERT INTO predictions 
    (user_id, ph, temp, rainfall, nitrogen, phosphorus, potassium, result)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $save->execute([$_SESSION['user']['id'], $ph, $temp, $rainfall, $n, $p, $k, $display_result]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartFarm | Crop Prediction</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8faf9; color: #333; }
        .form-card { border: none; border-radius: 20px; overflow: hidden; }
        .form-header { background: #2d6a4f; color: white; padding: 25px; }
        .input-group-text { background-color: #f1f8f5; border-right: none; color: #2d6a4f; }
        .form-control { border-left: none; padding: 12px; }
        .form-control:focus { border-color: #dee2e6; box-shadow: none; background-color: #fff; }
        .btn-predict { background: #2d6a4f; border: none; padding: 15px; font-weight: 700; border-radius: 12px; transition: 0.3s; }
        .btn-predict:hover { background: #1b4332; transform: scale(1.01); }
        .result-card { 
            background: #e9f5ee; border: 2px dashed #2d6a4f; border-radius: 15px; 
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .param-label { font-size: 0.85rem; font-weight: 600; color: #666; margin-bottom: 5px; display: block; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <a href="dashboard.php" class="text-decoration-none text-muted mb-4 d-inline-block">
                <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
            </a>

            <div class="card form-card shadow-lg">
                <div class="form-header text-center">
                    <i class="fas fa-microscope fa-3x mb-3"></i>
                    <h2 class="fw-bold">Crop Recommendation</h2>
                    <p class="mb-0 opacity-75">Enter soil conditions to get the best crop match</p>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <form method="POST">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <span class="param-label"><i class="fas fa-vial me-1"></i> Soil pH Level</span>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-droplet"></i></span>
                                    <input type="number" step="0.1" name="ph" class="form-control" placeholder="e.g. 6.5" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <span class="param-label"><i class="fas fa-temperature-high me-1"></i> Temperature (°C)</span>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-sun"></i></span>
                                    <input type="number" step="0.1" name="temp" class="form-control" placeholder="e.g. 28" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <span class="param-label"><i class="fas fa-cloud-showers-heavy me-1"></i> Rainfall (mm)</span>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-cloud-rain"></i></span>
                                    <input type="number" step="0.1" name="rainfall" class="form-control" placeholder="e.g. 200" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <span class="param-label"><i class="fas fa-flask me-1"></i> Nitrogen (N)</span>
                                <div class="input-group">
                                    <span class="input-group-text"><strong>N</strong></span>
                                    <input type="number" step="0.1" name="nitrogen" class="form-control" placeholder="e.g. 90" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <span class="param-label"><i class="fas fa-flask me-1"></i> Phosphorus (P)</span>
                                <div class="input-group">
                                    <span class="input-group-text"><strong>P</strong></span>
                                    <input type="number" step="0.1" name="phosphorus" class="form-control" placeholder="e.g. 42" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <span class="param-label"><i class="fas fa-flask me-1"></i> Potassium (K)</span>
                                <div class="input-group">
                                    <span class="input-group-text"><strong>K</strong></span>
                                    <input type="number" step="0.1" name="potassium" class="form-control" placeholder="e.g. 43" required>
                                </div>
                            </div>

                            <div class="col-12 mt-4">
                                <button class="btn btn-success btn-predict w-100 shadow-sm">
                                    <i class="fas fa-wand-magic-sparkles me-2"></i> Analyze & Predict
                                </button>
                            </div>
                        </div>
                    </form>

                    <?php if ($result !== null): ?>
                    <div class="result-card p-4 mt-5 text-center">
                        <h5 class="text-uppercase text-muted small fw-bold mb-2">Recommendation Result</h5>
                        <?php if ($result): ?>
                            <div class="display-5 fw-bold text-success mb-2">
                                <i class="fas fa-leaf me-2"></i><?= htmlspecialchars($result) ?>
                            </div>
                            <p class="text-muted">Based on your soil data, this crop is likely to thrive.</p>
                        <?php else: ?>
                            <div class="h4 text-danger fw-bold">
                                <i class="fas fa-exclamation-triangle me-2"></i>No Match Found
                            </div>
                            <p class="text-muted">The parameters provided don't match our current crop database.</p>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>