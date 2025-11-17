<?php
include('config/database.php');

$alert = ""; // Message variable

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // Insert into 'users' table
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $password, $role);
    if ($stmt->execute()) {
        $user_id = $stmt->insert_id; // Get the last inserted ID (user ID)

        // If role is 'donor', insert into 'donors' table
        if ($role === 'donor') {
            $blood_group = $_POST['blood_group'];
            $contact = $_POST['contact'];
            $city = $_POST['city'];

            $stmt2 = $conn->prepare("INSERT INTO donors (user_id, name, contact, city, blood_group, availability) VALUES (?, ?, ?, ?, ?, 1)");
            $stmt2->bind_param("issss", $user_id, $name, $contact, $city, $blood_group);
            $stmt2->execute();
            $stmt2->close();
        }

        $alert = '<div class="alert alert-success">Registration successful! <a href="login.php" class="alert-link">Login Here</a></div>';
    } else {
        $alert = '<div class="alert alert-danger">Error: ' . $stmt->error . '</div>';
    }
    $stmt->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Blood Donation System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-header bg-danger text-white text-center">
                    <h3>Register</h3>
                </div>
                <div class="card-body">
                    <?php echo $alert; ?>  <!-- Show alerts here -->
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" required placeholder="Enter your name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required placeholder="Enter your email">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required placeholder="Enter your password">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Register As</label>
                            <select id="role" name="role" class="form-select" required onchange="toggleDonorFields()">
                                <option value="">Select Role</option>
                                <option value="donor">Donor</option>
                                <option value="hospital">Hospital</option>
                                <option value="requester">Requester</option> <!-- New Option -->
                            </select>
                        </div>
                            <!-- Donor-Specific Fields (Hidden by Default) -->
    <div id="donor-fields" style="display: none;">
        <div class="mb-3">
            <label class="form-label">Blood Group</label>
            <select name="blood_group" class="form-select">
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
        <div class="mb-3">
            <label class="form-label">Contact Number</label>
            <input type="text" name="contact" class="form-control" placeholder="Enter contact number">
        </div>
        <div class="mb-3">
            <label class="form-label">City</label>
            <input type="text" name="city" class="form-control" placeholder="Enter city">
        </div>
    </div>


                        <div class="d-grid">
                            <button type="submit" class="btn btn-danger">Register</button>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-center">
                    Already have an account? <a href="login.php" class="text-danger">Login here</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleDonorFields() {
    var role = document.getElementById("role").value;
    var donorFields = document.getElementById("donor-fields");
    donorFields.style.display = (role === "donor") ? "block" : "none";
}
</script>

</body>
</html>
