<?php
session_start();
include 'config/database.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_msg = $error_msg = "";

// Fetch user details
$sql = "SELECT name, email,role FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL Error: " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User not found.");
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);

    // Update user details
    $update_sql = "UPDATE users SET name = ?, email = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);

    if (!$update_stmt) {
        die("SQL Error: " . $conn->error);
    }

    $update_stmt->bind_param("sssi", $name, $email, $contact, $user_id);

    if ($update_stmt->execute()) {
        $success_msg = "Profile updated successfully!";
        // Refresh user data
        $user['name'] = $name;
        $user['email'] = $email;
    } else {
        $error_msg = "Error updating profile: " . $conn->error;
    }

    $update_stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>Edit Profile</h1>
</header>

<section>
    <h2>Update Your Information</h2>

    <?php if ($success_msg) { echo "<p style='color:green;'>$success_msg</p>"; } ?>
    <?php if ($error_msg) { echo "<p style='color:red;'>$error_msg</p>"; } ?>

    <form method="POST" action="">
        <label for="name">Full Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']); ?>" required>

        <label for="email">Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']); ?>" required>


        <button type="submit">Update Profile</button>
    </form>

    <br>
    <a href="profile.php">Back to Profile</a> | <a href="dashboard.php">Back to Dashboard</a>
</section>

<footer>
    <?php include 'includes/footer.php'; ?>
</footer>

</body>
</html>
