<?php
session_start();
include 'config/database.php';
include 'includes/header.php';

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $contact = htmlspecialchars($_POST['contact']);
    $blood_group = htmlspecialchars($_POST['blood_group']);
    $city = htmlspecialchars($_POST['city']);
    $units_required = intval($_POST['units_required']);
    $message = htmlspecialchars($_POST['message']);
    
    // Default status
    $status = "Pending"; 

    // Insert request (user_id can be NULL)
    $sql = "INSERT INTO blood_requests (user_id, name, email, contact, blood_group, city, message, units_required, request_date, status) 
            VALUES (NULLIF('$user_id', ''), '$name', '$email', '$contact', '$blood_group', '$city', '$message', '$units_required', NOW(), '$status')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['success_msg'] = "Your blood request has been submitted successfully!";
        header("Location: dashboard.php"); // Redirect to Dashboard
        exit();
    } else {
        $_SESSION['error_msg'] = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Blood - Blood Donation System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <h1>Request Blood</h1>
    </header>

    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="register.php">Register</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="donor_list.php">Donor List</a></li>
        </ul>
    </nav>

    <section>
        <h2>Submit a Blood Request</h2>

        <!-- Display success or error messages -->
        <?php 
        if (isset($_SESSION['success_msg'])) {
            echo "<p style='color:green;'>".$_SESSION['success_msg']."</p>";
            unset($_SESSION['success_msg']); // Clear message after displaying
        }
        if (isset($_SESSION['error_msg'])) {
            echo "<p style='color:red;'>".$_SESSION['error_msg']."</p>";
            unset($_SESSION['error_msg']); // Clear message after displaying
        }
        ?>

        <form method="POST" action="">
            <label for="name">Full Name:</label>
            <input type="text" name="name" required>

            <label for="email">Email:</label>
            <input type="email" name="email" required>

            <label for="contact">Contact Number:</label>
            <input type="text" name="contact" required>

            <label for="blood_group">Blood Group:</label>
            <select name="blood_group" required>
                <option value="">Select</option>
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B-">B-</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
                <option value="AB+">AB+</option>
                <option value="AB-">AB-</option>
            </select>

            <label for="city">City:</label>
            <input type="text" name="city" required>

            <label for="units_required">Units Required:</label>
            <input type="number" name="units_required" required>

            <label for="message">Additional Message:</label>
            <textarea name="message"></textarea>

            <button type="submit">Submit Request</button>
        </form>
    </section>

    <footer>
        <?php include 'includes/footer.php'; ?>
    </footer>

</body>
</html>

<?php
$conn->close();
?>
