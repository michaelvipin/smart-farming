<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'farmer') {
    header("Location: ../auth/login.php");
    exit();
}
$user_name = $_SESSION['user']['name'] ?? 'Farmer'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartFarm | Farmer Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
        }
        .navbar-brand { font-weight: 700; color: #2d6a4f !important; }
        .card {
            border: none;
            border-radius: 15px;
            transition: transform 0.2s;
        }
        .card:hover { transform: translateY(-5px); }
        .btn-custom {
            border-radius: 10px;
            padding: 12px 20px;
            font-weight: 600;
        }
        .welcome-section {
            background: linear-gradient(135deg, #2d6a4f, #52b788);
            color: white;
            padding: 40px;
            border-radius: 20px;
            margin-bottom: 30px;
        }
        .icon-box {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: #2d6a4f;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="fas fa-leaf me-2"></i>SmartFarm</a>
        <div class="ms-auto">
            <a href="../auth/logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="welcome-section shadow">
        <h1>Hello, <?php echo htmlspecialchars($user_name); ?>!</h1>
        <p class="lead">Optimize your yield today with smart crop analytics.</p>
    </div>

    <div class="row g-4">
      <div class="row g-4">
    <div class="col-md-4">
        <div class="card p-4 shadow-sm text-center h-100">
            <div class="icon-box text-success"><i class="fas fa-seedling"></i></div>
            <h4 class="fw-bold">New Prediction</h4>
            <p class="text-muted small">Analyze soil & weather data for the best crop match.</p>
            <a href="predict.php" class="btn btn-success btn-custom w-100 mt-auto">
                Start Analysis
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4 shadow-sm text-center h-100 border-info-subtle">
            <div class="icon-box text-info"><i class="fas fa-cloud-sun-rain"></i></div>
            <h4 class="fw-bold">Weather Advisory</h4>
            <p class="text-muted small">Get real-time farming tips based on local forecasts.</p>
            <a href="weather_tips.php" class="btn btn-info btn-custom text-white w-100 mt-auto">
                View Advisory
            </a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4 shadow-sm text-center h-100">
            <div class="icon-box text-primary"><i class="fas fa-history"></i></div>
            <h4 class="fw-bold">Past Records</h4>
            <p class="text-muted small">Review your previous soil analyses and results.</p>
            <a href="history.php" class="btn btn-primary btn-custom w-100 mt-auto">
                View History
            </a>
        </div>
    </div>
</div>  
    

    <div class="mt-5 text-center text-muted">
        <small><i class="fas fa-lightbulb me-1"></i> Tip: Frequent soil testing leads to 20% higher efficiency.</small>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>