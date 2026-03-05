<?php
require "dbconnection.php";

// Query all cars
$sql   = "SELECT * FROM package";
$query = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Car Dashboard</title>
  <link rel="stylesheet" href="css/car.css">
  <style>
    .add-btn {
      display: inline-block;
      margin-bottom: 15px;
      padding: 10px 20px;
      background: #3498db;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
      transition: background 0.3s ease;
    }
    .add-btn:hover {
      background: #2980b9;
    }
    

.actions a {
  margin: 0 5px;
  padding: 6px 12px;
  font-size: 14px;
  border-radius: 4px;
  text-decoration: none;
  color: #fff;
}

.edit-btn {
  background: #17a2b8;
}

.edit-btn:hover {
  background: #117a8b;
}

.delete-btn {
  background: #dc3545;
}

.delete-btn:hover {
  background: #c82333;
}
  </style>
</head>
<body>
    
<div class="layout">
  <aside class="sidebar">
    <h2>CWSMS</h2>
    <ul>
      <li><a href="index.php" >📊 Dashboard</a></li>
      <li><a href="car.php" class="active">🚗 Car</a></li>
      <li><a href="package.php">📦 Packages</a></li>
      <li><a href="servicepackage.php">🛠 ServicePackages</a></li>
      <li><a href="payment.php">💳 Payment</a></li>
      <li><a href="reports.php">📈 Reports</a></li>
      <li><a href="logout.php">🔒 Logout</a></li>
    </ul>
  </aside>

  <div class="main">
    <div class="header">
      <div class="card">
        <h1>Package Management</h1>
          <p>Define and manage the service packages available to customers.</p>
      </div>
    </div>

    <section class="dashboard-section">
      <h2 class="section-title">Package Information</h2>

      <!-- Add Car Button -->
      <a href="package_registration.php" class="add-btn">➕ Add a package</a>

      <table class="car-table">
        <thead>
          <tr>
            <th>PackageNumber</th>
            <th>PackageName</th>
            <th>PackageDescription</th>
            <th>PackagePrice</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($query)) : ?>
            <tr>
              <td><?php echo $row['PackageNumber']; ?></td>
              <td><?php echo $row['PackageName']; ?></td>
              <td><?php echo $row['PackageDescription']; ?></td>
              <td><?php echo $row['PackagePrice']; ?></td>
            
          <td class="actions">
            <a href="update.php?id=<?= $user['id'] ?>" class="edit-btn">Edit</a>
            <a href="delete.php?id=<?= $user['id'] ?>" class="delete-btn">Delete</a>
          </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </section>
  </div>
</div>

</body>
</html>
