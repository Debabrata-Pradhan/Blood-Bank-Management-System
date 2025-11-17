<?php
session_start();
include('config/database.php'); // Include database connection

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role']; // Get user role

// Load sidebar based on role
if ($role == "donor") {
    include('includes/sidebar_donor.php');
} elseif ($role == "hospital") {
    include('includes/sidebar_hospital.php');
} else {
    echo "Invalid role!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation History - Blood Donation System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            background-color: #f8f9fa;
        }
        .content {
            flex: 1;
            padding: 20px;
        }
    </style>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">Blood Donation System</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link btn btn-outline-light btn-sm" href="logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Dashboard Content -->
<div class="container mt-5">
    <h3 class="text-center text-danger">Donation History</h3>

    <div class="card shadow-lg mt-4">
        <div class="card-header bg-danger text-white text-center">
            <h5>Your Blood Donation Records</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-danger">
                    <tr>
                        <th>Donation ID</th>
                        <th>Blood Group</th>
                        <th><?php echo ($role == "donor") ? "Recipient (Hospital)" : "Donor"; ?></th>
                        <th>Donation Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($role == "donor") {
                        $query = "SELECT d.id, d.blood_group, h.name AS recipient_name, d.donation_date, d.status 
                                  FROM donations d 
                                  JOIN hospitals h ON d.hospital_id = h.id 
                                  WHERE d.donor_id = ?";
                    } else { // Hospital role
                        $query = "SELECT d.id, d.blood_group, u.name AS recipient_name, d.donation_date, d.status 
                                  FROM donations d 
                                  JOIN users u ON d.donor_id = u.id 
                                  WHERE d.hospital_id = ?";
                    }

                    $stmt = $conn->prepare($query);
                    $stmt->bind_param("i", $user_id);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($row['id']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['blood_group']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['recipient_name']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['donation_date']) . '</td>';
                            echo '<td>' . ($row['status'] == 1 ? '<span class="badge bg-success">Completed</span>' : '<span class="badge bg-warning">Pending</span>') . '</td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="5" class="text-center text-muted">No donation history found.</td></tr>';
                    }

                    $stmt->close();
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
