<?php
session_start();
include 'dbconnection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $plateNumber = trim($_POST['PlateNumber'] ?? '');
    $CarType     = trim($_POST['CarType'] ?? '');
    $CarSize     = trim($_POST['CarSize'] ?? '');
    $DriverName  = trim($_POST['DriverName'] ?? '');
    $PhoneNumber = trim($_POST['PhoneNumber'] ?? '');

    if (empty($plateNumber)) {
        echo "<script>alert('Error: PlateNumber is required.');</script>";
    } else {
        // Prepared statement
        $stmt = $conn->prepare("INSERT INTO Car (PlateNumber, CarType, CarSize, DriverName, PhoneNumber) VALUES (?, ?, ?, ?, ?)");
        if ($stmt === false) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("sssss", $plateNumber, $CarType, $CarSize, $DriverName, $PhoneNumber);

        if ($stmt->execute()) {
            echo "<script>alert('Car saved successfully!'); window.location='car.php';</script>";
        } else {
            echo "<script>alert('Error saving car: " . $stmt->error . "');</script>";
        }

        $stmt->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Management</title>
    <link rel="stylesheet" href="css/car.css">
</head>
<body>
    <div class="main">
        <div class="container">

            <!-- Top Section -->
            <div class="top-section">
                <h2>Car Management</h2>
                <p>Register new cars and manage existing records below.</p>
            </div>

            <!-- Car Registration Form -->
            <div class="form-card">
                <h2>Register a Car</h2>
                <form action="car.php" method="POST">
                    <label for="plate">Plate Number:</label>
                    <input type="text" id="plate" name="PlateNumber" required>

                    <label for="type">Car Type:</label>
                    <input type="text" id="type" name="CarType" required>

                    <label for="size">Car Size:</label>
                    <input type="text" id="size" name="CarSize" required>

                    <label for="driver">Driver Name:</label>
                    <input type="text" id="driver" name="DriverName" required>

                    <label for="phone">Phone Number:</label>
                    <input type="text" id="phone" name="PhoneNumber" required>

                    <button type="submit">Save Car</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
