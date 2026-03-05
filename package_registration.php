<?php
include 'dbconnection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $packageNumber = $_POST['PackageNumber'] ?? '';
    $PackageName     = $_POST['PackageName'] ?? '';
    $PackageDescription    = $_POST['PackageDescription'] ?? '';
    $PackagePrice = $_POST['PAckagePrice'] ?? '';
    $PhoneNumber = $_POST['PhoneNumber'] ?? '';

    if (empty($plateNumber)) {
        echo "<script>alert('Error: PAckageNumber is required.');</script>";
    } else {
        $sql = "INSERT INTO package (PackageNumber, PackageName, PackageDescription, PackagePrice)
                VALUES ('$PackageNumber', '$PackageName', '$PackageDescription', '$PackagePrice')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Car saved successfully!');</script>";
        } else {
            echo "<script>alert('Error: " . $conn->error . "');</script>";
        }
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   <link rel="stylesheet" href="css/car.css">
</head>
<body>
    <div class="main">
    <div class="container">
        <div class="form-card">
            <h2>Register a Car</h2>
            <form action="car.php" method="POST">
                <label>PackageNumber:</label>
                <input type="text" name="PackageNumber" required>

                <label>PackageName:</label>
                <input type="text" name="PackageName" required>

                <label>PackageDescription:</label>
                <input type="text" name="PackageDescription" required>

                <label>PackagePrice:</label>
                <input type="text" name="PackagePrice" required>

   

                <button type="submit">Save Package</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>