<?php
session_start();
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
require_once 'includes/db.php';
include 'includes/header.php';

$totalCars      = $conn->query("SELECT COUNT(*) as c FROM Car")->fetch_assoc()['c'];
$totalPackages  = $conn->query("SELECT COUNT(*) as c FROM Package")->fetch_assoc()['c'];
$totalServices  = $conn->query("SELECT COUNT(*) as c FROM ServicePackage")->fetch_assoc()['c'];
$totalRevenue   = $conn->query("SELECT SUM(AmountPaid) as s FROM Payment")->fetch_assoc()['s'] ?? 0;

$recentServices = $conn->query("
    SELECT sp.ServicePackageID, c.PlateNumber, c.DriverName, pk.PackageName, pk.PackagePrice, sp.ServiceDate
    FROM ServicePackage sp
    JOIN Car c ON sp.CarID = c.CarID
    JOIN Package pk ON sp.PackageID = pk.PackageID
    ORDER BY sp.ServiceDate DESC
    LIMIT 5
");
?>

<div class="page-header">
    <h2>📊 Dashboard</h2>
    <span style="color:#7f8c8d; font-size:0.85rem;"><?= date('l, F j, Y') ?></span>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Cars</div>
        <div class="stat-value"><?= $totalCars ?></div>
        <div class="stat-sub">Registered vehicles</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Packages</div>
        <div class="stat-value"><?= $totalPackages ?></div>
        <div class="stat-sub">Wash packages</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Services</div>
        <div class="stat-value"><?= $totalServices ?></div>
        <div class="stat-sub">Total services done</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Revenue</div>
        <div class="stat-value"><?= number_format($totalRevenue) ?></div>
        <div class="stat-sub">Rwf collected</div>
    </div>
</div>

<div class="card">
    <div class="card-title">🕐 Recent Services</div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Plate Number</th>
                    <th>Driver Name</th>
                    <th>Package</th>
                    <th>Price (Rwf)</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($recentServices->num_rows > 0): ?>
                    <?php while($row = $recentServices->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['ServicePackageID'] ?></td>
                        <td><strong><?= htmlspecialchars($row['PlateNumber']) ?></strong></td>
                        <td><?= htmlspecialchars($row['DriverName']) ?></td>
                        <td>
                            <?php
                                $cls = strtolower(explode(' ', $row['PackageName'])[0]);
                                echo "<span class='badge badge-{$cls}'>" . htmlspecialchars($row['PackageName']) . "</span>";
                            ?>
                        </td>
                        <td><?= number_format($row['PackagePrice']) ?></td>
                        <td><?= $row['ServiceDate'] ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align:center; color:#aaa; padding:30px;">No services recorded yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
