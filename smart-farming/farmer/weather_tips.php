<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'farmer') {
    header("Location: ../auth/login.php");
    exit();
}

$tips = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $temp = $_POST['temperature'];
    $rain = $_POST['rainfall'];
    $season = $_POST['season'];

    /* Rules Logic (Stayed the same as your request) */
    if ($temp > 40) {
        $tips[] = ["icon" => "fa-temperature-high", "color" => "text-danger", "text" => "Extreme heat: Use shade nets and increase irrigation frequency."];
    } elseif ($temp < 10) {
        $tips[] = ["icon" => "fa-snowflake", "color" => "text-primary", "text" => "Low temperature risk: Protect crops from frost using mulching."];
    } else {
        $tips[] = ["icon" => "fa-thermometer-half", "color" => "text-success", "text" => "Temperature is stable for most local crops."];
    }

    if ($rain < 50) {
        $tips[] = ["icon" => "fa-tint-slash", "color" => "text-warning", "text" => "Dry spell: Switch to drip irrigation to conserve water."];
    } elseif ($rain > 300) {
        $tips[] = ["icon" => "fa-cloud-showers-heavy", "color" => "text-info", "text" => "Heavy rain: Ensure drainage is clear to prevent root rot."];
    } else {
        $tips[] = ["icon" => "fa-cloud-sun-rain", "color" => "text-success", "text" => "Rainfall levels are currently optimal."];
    }

    if ($season == "Kharif") {
        $tips[] = ["icon" => "fa-seedling", "color" => "text-success", "text" => "Kharif Phase: Focus on Rice, Maize, or Cotton maintenance."];
    } elseif ($season == "Rabi") {
        $tips[] = ["icon" => "fa-wheat-awn", "color" => "text-warning", "text" => "Rabi Phase: Ideal for Wheat, Barley, or Mustard growth."];
    } else {
        $tips[] = ["icon" => "fa-sun", "color" => "text-orange", "text" => "Summer: Prioritize short-duration crops and moisture retention."];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartFarm | Weather Advisory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f0f4f8; }
        .advisory-card { border: none; border-radius: 20px; }
        .header-gradient { 
            background: linear-gradient(135deg, #0dcaf0, #0077b6); 
            color: white; border-radius: 20px 20px 0 0; padding: 30px; 
        }
        .form-label { font-weight: 600; font-size: 0.9rem; color: #495057; }
        .input-group-text { background: white; border-right: none; color: #0dcaf0; }
        .form-control, .form-select { border-left: none; padding: 12px; }
        .form-control:focus, .form-select:focus { box-shadow: none; border-color: #dee2e6; }
        .tip-item { 
            border-left: 4px solid #0dcaf0; background: #fff; 
            margin-bottom: 15px; transition: 0.3s;
        }
        .tip-item:hover { transform: translateX(5px); }
        .btn-advisory { background: #0dcaf0; border: none; color: white; font-weight: 700; padding: 12px; border-radius: 10px; }
        .btn-advisory:hover { background: #0baccc; color: white; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            
            <a href="dashboard.php" class="text-decoration-none text-muted mb-4 d-inline-block">
                <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
            </a>

            <div class="card advisory-card shadow-lg mb-4">
                <div class="header-gradient text-center">
                    <i class="fas fa-cloud-sun fa-3x mb-3"></i>
                    <h2 class="fw-bold">Weather Advisory System</h2>
                    <p class="mb-0 opacity-75">Climate-smart tips for your farm</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Current Temperature</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-thermometer-half"></i></span>
                                    <input type="number" step="0.1" name="temperature" class="form-control" placeholder="°C" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Recent Rainfall</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-cloud-rain"></i></span>
                                    <input type="number" step="0.1" name="rainfall" class="form-control" placeholder="mm" required>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Current Farming Season</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                    <select name="season" class="form-select" required>
                                        <option value="">Choose season...</option>
                                        <option value="Kharif">Kharif (Monsoon)</option>
                                        <option value="Rabi (Winter)">Rabi (Winter)</option>
                                        <option value="Summer">Summer</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 mt-4">
                                <button class="btn btn-advisory w-100 shadow-sm">
                                    Analyze & Generate Tips
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <?php if (!empty($tips)): ?>
                <div class="mt-4">
                    <h4 class="fw-bold mb-3 text-dark"><i class="fas fa-lightbulb text-warning me-2"></i>Actionable Insights</h4>
                    <?php foreach ($tips as $tip): ?>
                        <div class="tip-item p-3 shadow-sm rounded d-flex align-items-center">
                            <div class="me-3 fs-3 <?= $tip['color'] ?>">
                                <i class="fas <?= $tip['icon'] ?> fa-fw"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-semibold text-secondary"><?= $tip['text'] ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

</body>
</html>