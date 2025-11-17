<?php
session_start();
include('config/database.php'); // Include database connection

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user details
$user_id = $_SESSION['user_id'];
$sql = "SELECT name FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$user_name = $user['name'];
$role = $_SESSION['role']; // Get user role
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Blood Donation System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
        }
        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: #dc3545; /* Red */
            padding: 20px;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
        }
        .sidebar a {
            color: white;
            display: block;
            padding: 10px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #b02a37;
        }
        .content {
            margin-left: 250px;
            padding: 20px;
            width: calc(100% - 250px);
        }
    </style>
</head>
<body class="bg-light">

<!-- Sidebar -->
<?php
if ($role == "donor") {
    include('includes/sidebar_donor.php');
} elseif ($role == "hospital") {
    include('includes/sidebar_hospital.php');
} elseif($role=="requester") {
    include('includes/sidebar_requester.php');
}
else{
    
    echo "<div class='alert alert-danger'>Invalid role!</div>";
    exit();
}
?>

<!-- Main Content -->
<div class="content">
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Blood Donation System</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white">Welcome, <?php echo htmlspecialchars($user_name); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light btn-sm" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h3 class="text-center">Welcome, <?php echo htmlspecialchars($user_name); ?>!</h3>
        <p class="text-center">Find blood donors easily.</p>

        <!-- Donor Search Form -->
        <div class="card shadow-lg mt-4">
            <div class="card-header bg-danger text-white text-center">
                <h5>Search for Blood Donors</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-8">
                        <select name="blood_group" class="form-select" required>
                            <option value="">Select Blood Group</option>
                            <option value="A+">A+</option>
                            <option value="O+">O+</option>
                            <option value="B+">B+</option>
                            <option value="AB+">AB+</option>
                            <option value="A-">A-</option>
                            <option value="O-">O-</option>
                            <option value="B-">B-</option>
                            <option value="AB-">AB-</option>
                        </select>
                    </div>
                    <div class="col-md-4 d-grid">
                        <button type="submit" class="btn btn-danger">Search</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Search Results -->
        <?php
        if (isset($_GET['blood_group']) && !empty($_GET['blood_group'])) {
            $blood_group = $_GET['blood_group'];

            // Use prepared statement for security
            $stmt = $conn->prepare("SELECT name, contact, city, availability FROM donors WHERE blood_group = ?");
            $stmt->bind_param("s", $blood_group);
            $stmt->execute();
            $result = $stmt->get_result();

            echo '<div class="card shadow-lg mt-4">';
            echo '<div class="card-header bg-success text-white"><h5>Available Donors</h5></div>';
            echo '<div class="card-body">';
            if ($result->num_rows > 0) {
                echo '<table class="table table-striped">';
                echo '<thead><tr><th>Name</th><th>Contact</th><th>City</th><th>Availability</th></tr></thead>';
                echo '<tbody>';
                while ($row = $result->fetch_assoc()) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['contact']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['city']) . '</td>';
                    echo '<td>' . ($row['availability'] ? '<span class="badge bg-success">Available</span>' : '<span class="badge bg-secondary">Not Available</span>') . '</td>';
                    echo '</tr>';
                }
                echo '</tbody>';
                echo '</table>';
            } else {
                echo '<div class="alert alert-warning text-center">No donors found for ' . htmlspecialchars($blood_group) . '</div>';
            }
            echo '</div></div>';

            $stmt->close();
        }
        ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
