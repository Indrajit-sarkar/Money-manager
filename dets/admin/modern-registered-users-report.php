<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('../includes/dbconnection.php');

if (strlen($_SESSION['detsaid']) == 0) {
    header('location:modern-admin-login.php');
    exit();
}

$admin_username = $_SESSION['admin_username'];

// Default: last 30 days
$from = isset($_POST['fromdate']) ? $_POST['fromdate'] : date('Y-m-d', strtotime('-30 days'));
$to = isset($_POST['todate']) ? $_POST['todate'] : date('Y-m-d');

$users = mysqli_query($con, "SELECT * FROM tbluser WHERE DATE(RegDate) BETWEEN '$from' AND '$to' ORDER BY RegDate DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Money Manager — Registered Users Report</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="../css/modern-styles.css" rel="stylesheet">
</head>

<body class="dashboard-wrapper admin-wrapper">
    <nav class="modern-navbar admin-navbar">
        <div>
            <a href="modern-admin-dashboard.php" class="navbar-brand-modern"><i class="fas fa-shield-halved"></i> Admin
                Panel</a>
            <div class="nav-user-section">
                <div class="nav-user-info">
                    <div class="user-avatar"><i class="fas fa-user-gear"></i></div>
                    <span>
                        <?php echo htmlspecialchars($admin_username); ?>
                    </span>
                </div>
                <a href="admin-logout.php" class="nav-logout"><i class="fas fa-arrow-right-from-bracket"></i> Logout</a>
            </div>
        </div>
    </nav>

    <aside class="modern-sidebar admin-sidebar">
        <ul class="sidebar-menu">
            <li><a href="modern-admin-dashboard.php"><i class="fas fa-house"></i> Dashboard</a></li>
            <li><a href="modern-category-management.php"><i class="fas fa-tags"></i> Categories</a></li>
            <li><a href="modern-user-management.php"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="modern-user-report.php"><i class="fas fa-chart-bar"></i> User Report</a></li>
            <li><a href="modern-registered-users-report.php" class="active"><i class="fas fa-user-check"></i>
                    Registrations</a></li>
            <li><a href="modern-admin-profile.php"><i class="fas fa-user-gear"></i> Profile</a></li>
            <li><a href="modern-admin-change-password.php"><i class="fas fa-key"></i> Password</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <div class="page-header">
            <h1>Registered Users Report</h1>
            <p>Users registered within a date range</p>
        </div>

        <div class="content-panel" style="margin-bottom: 30px;">
            <h2><i class="fas fa-calendar-days"></i> Date Range</h2>
            <form method="POST" action=""
                style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 16px; align-items: end;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="fromdate"><i class="fas fa-calendar"></i> From</label>
                    <input type="date" id="fromdate" name="fromdate" class="form-control-modern"
                        value="<?php echo $from; ?>">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="todate"><i class="fas fa-calendar"></i> To</label>
                    <input type="date" id="todate" name="todate" class="form-control-modern" value="<?php echo $to; ?>">
                </div>
                <button type="submit" name="submit" class="btn-modern btn-admin" style="height: 48px;">
                    <i class="fas fa-search"></i> Filter
                </button>
            </form>
        </div>

        <div class="content-panel">
            <h2><i class="fas fa-user-check"></i> Results (
                <?php echo mysqli_num_rows($users); ?>)
            </h2>
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Registered</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($users && mysqli_num_rows($users) > 0) {
                        $cnt = 1;
                        while ($row = mysqli_fetch_array($users)) {
                            echo "<tr>";
                            echo "<td>" . $cnt . "</td>";
                            echo "<td><strong>" . htmlspecialchars($row['FullName']) . "</strong></td>";
                            echo "<td>" . htmlspecialchars($row['Email']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['MobileNumber']) . "</td>";
                            echo "<td>" . date('d M Y, h:i A', strtotime($row['RegDate'])) . "</td>";
                            echo "</tr>";
                            $cnt++;
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align: center; padding: 40px; opacity: 0.5;'>
                                <i class='fas fa-user-slash' style='font-size: 32px; display: block; margin-bottom: 12px;'></i>
                                No registrations found in this range
                              </td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>