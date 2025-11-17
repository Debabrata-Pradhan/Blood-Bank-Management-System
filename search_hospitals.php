<?php
include 'config/database.php';

$city = isset($_GET['city']) ? $_GET['city'] : '';
$blood_group = isset($_GET['blood_group']) ? $_GET['blood_group'] : '';
$hospital_name = isset($_GET['hospital_name']) ? $_GET['hospital_name'] : '';

$sql = "SELECT * FROM hospitals WHERE 1=1";

if (!empty($city)) {
    $sql .= " AND city LIKE ?";
}
if (!empty($blood_group)) {
    $sql .= " AND blood_available = ?";
}
if (!empty($hospital_name)) {
    $sql .= " AND name LIKE ?";
}

$stmt = $conn->prepare($sql);

if (!empty($city) && !empty($blood_group) && !empty($hospital_name)) {
    $city = "%$city%";
    $hospital_name = "%$hospital_name%";
    $stmt->bind_param("sss", $city, $blood_group, $hospital_name);
} elseif (!empty($city) && !empty($blood_group)) {
    $city = "%$city%";
    $stmt->bind_param("ss", $city, $blood_group);
} elseif (!empty($city) && !empty($hospital_name)) {
    $city = "%$city%";
    $hospital_name = "%$hospital_name%";
    $stmt->bind_param("ss", $city, $hospital_name);
} elseif (!empty($blood_group) && !empty($hospital_name)) {
    $hospital_name = "%$hospital_name%";
    $stmt->bind_param("ss", $blood_group, $hospital_name);
} elseif (!empty($city)) {
    $city = "%$city%";
    $stmt->bind_param("s", $city);
} elseif (!empty($blood_group)) {
    $stmt->bind_param("s", $blood_group);
} elseif (!empty($hospital_name)) {
    $hospital_name = "%$hospital_name%";
    $stmt->bind_param("s", $hospital_name);
}

$stmt->execute();
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Hospitals</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <h1>Search Hospitals</h1>
</header>

<section>
    <form method="GET">
        <input type="text" name="hospital_name" placeholder="Hospital Name" value="<?= htmlspecialchars($hospital_name); ?>">
        <input type="text" name="city" placeholder="City" value="<?= htmlspecialchars($city); ?>">
        <select name="blood_group">
            <option value="">Select Blood Group</option>
            <option value="A+" <?= ($blood_group == "A+") ? "selected" : "" ?>>A+</option>
            <option value="A-" <?= ($blood_group == "A-") ? "selected" : "" ?>>A-</option>
            <option value="B+" <?= ($blood_group == "B+") ? "selected" : "" ?>>B+</option>
            <option value="B-" <?= ($blood_group == "B-") ? "selected" : "" ?>>B-</option>
            <option value="O+" <?= ($blood_group == "O+") ? "selected" : "" ?>>O+</option>
            <option value="O-" <?= ($blood_group == "O-") ? "selected" : "" ?>>O-</option>
            <option value="AB+" <?= ($blood_group == "AB+") ? "selected" : "" ?>>AB+</option>
            <option value="AB-" <?= ($blood_group == "AB-") ? "selected" : "" ?>>AB-</option>
        </select>
        <button type="submit">Search</button>
    </form>

    <h2>Search Results</h2>
    <table border="1">
        <tr>
            <th>Hospital Name</th>
            <th>City</th>
            <th>Address</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['name']); ?></td>
            <td><?= htmlspecialchars($row['contact']); ?></td>
            <td><?= htmlspecialchars($row['address']); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</section>

<footer>
    <p>Blood Donation System</p>
</footer>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
