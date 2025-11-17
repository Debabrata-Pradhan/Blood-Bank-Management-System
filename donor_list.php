<?php
session_start();
include 'config/database.php';
include 'includes/header.php';

// Fetch donors from the database
$sql = "SELECT name, blood_group, city, contact FROM donors ORDER BY blood_group ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor List - Blood Donation System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <h1>Donor List</h1>
    </header>

    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="register.php">Register</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="request_blood.php">Request Blood</a></li>
        </ul>
    </nav>

    <section>
        <h2>Available Blood Donors</h2>

        <?php if ($result->num_rows > 0) { ?>
            <table border="1">
                <tr>
                    <th>Name</th>
                    <th>Blood Group</th>
                    <th>City</th>
                    <th>Contact</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['blood_group']); ?></td>
                        <td><?php echo htmlspecialchars($row['city']); ?></td>
                        <td><?php echo htmlspecialchars($row['contact']); ?></td>
                    </tr>
                <?php } ?>
            </table>
        <?php } else { ?>
            <p>No donors available at the moment.</p>
        <?php } ?>
    </section>

    <footer>
        <?php include 'includes/footer.php'; ?>
    </footer>

</body>
</html>

<?php
$conn->close();
?>
