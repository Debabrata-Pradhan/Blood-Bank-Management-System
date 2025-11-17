<?php
session_start();
include 'config/database.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Prepare SQL Query
$sql = "SELECT name, email, role FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL Error: " . $conn->error); // Debugging: Show SQL error if the query fails
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("User not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>My Profile</h1>
</header>

<section>
    <h2>User Information</h2>

    <table border="1">
        <tr>
            <th>Name:</th>
            <td><?= htmlspecialchars($user['name']); ?></td>
        </tr>
        <tr>
            <th>Email:</th>
            <td><?= htmlspecialchars($user['email']); ?></td>
        </tr>
      
        <tr>
            <th>Role:</th>
            <td><?= ucfirst($user['role']); ?></td>
        </tr>
    </table>

    <br>
    <a href="edit_profile.php">Edit Profile</a> | <a href="dashboard.php">Back to Dashboard</a>
</section>

<footer>
    <?php include 'includes/footer.php'; ?>
</footer>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
