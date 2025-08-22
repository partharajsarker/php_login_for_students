<?php
$success = false;

// Database connection (update with your DB details)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "students"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $fullname = $_POST["fullname"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $gender = $_POST["gender"];
    $dop = $_POST["dop"];
    $address = $_POST["address"];
    $reg_date = date("Y-m-d H:i:s");

    $sql = "INSERT INTO students (fullname, email, phone, gender, dop, address, reg_date) 
            VALUES ('$fullname', '$email', '$phone', '$gender', '$dop', '$address', '$reg_date')";

    if ($conn->query($sql) === TRUE) {
        $success = true;
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
</head>
<body>
    <?php if ($success): ?>
        <div class="success">Registration successful</div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone" required>

        <select name="gender" required>
            <option value="">Select gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>

        <input type="date" name="dop" required>
        <textarea name="address" placeholder="Address" required></textarea>
        <button type="submit">Register</button>
    </form>
</body>
</html>
