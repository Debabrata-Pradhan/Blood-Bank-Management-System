<?php
session_start();
include 'config/database.php';
include 'includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Donation System</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
        <div class="container">
            <a class="navbar-brand" href="index.php">Blood Donation System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="register.php">Register as Donor</a></li>
                    <li class="nav-item"><a class="nav-link" href="register_hospital.php">Register as Hospital</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="donor_list.php">Donor List</a></li>
                    <li class="nav-item"><a class="nav-link" href="request_blood.php">Request Blood</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="container text-center mt-5">
        <h1>Welcome to the Blood Donation System</h1>
        <p class="lead">Blood donation is a noble act that helps save lives. Join us in making a difference by donating blood.</p>
        
        <!-- Registration Buttons -->
        <a href="register.php" class="btn btn-danger btn-lg">Register as Donor</a>
        <a href="register_hospital.php" class="btn btn-primary btn-lg">Register as Hospital</a>
    </div>

    <!-- Footer -->
    <footer class="text-center bg-light py-3 mt-5">
        <?php include 'includes/footer.php'; ?>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
