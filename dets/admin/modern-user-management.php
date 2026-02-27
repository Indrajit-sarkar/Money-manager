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
$users = mysqli_query($con, "SELECT u.*, (SELECT COUNT(*) FROM tblexpense WHERE UserId=u.ID) as expense_count, (SELECT COALESCE(SUM(ExpenseCost),0) FROM tblexpense WHERE UserId=u.ID) as total_spent FROM tbluser u ORDER BY u.RegDate DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Money Manager — User Management</title>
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
            <li><a href="modern-user-management.php" class="active"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="modern-user-report.php"><i class="fas fa-chart-bar"></i> User Report</a></li>
            <li><a href="modern-registered-users-report.php"><i class="fas fa-user-check"></i> Registrations</a></li>
            <li><a href="modern-admin-profile.php"><i class="fas fa-user-gear"></i> Profile</a></li>
            <li><a href="modern-admin-change-password.php"><i class="fas fa-key"></i> Password</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <div class="page-header">
            <h1>User Management</h1>
            <p>All registered users and their activity</p>
        </div>

        <div class="content-panel">
            <h2><i class="fas fa-users"></i> All Users</h2>
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Expenses</th>
                        <th>Total Spent</th>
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
                            echo "<td>" . $row['expense_count'] . "</td>";
                            echo "<td>₹" . number_format($row['total_spent'], 2) . "</td>";
                            echo "<td>" . date('d M Y', strtotime($row['RegDate'])) . "</td>";
                            echo "</tr>";
                            $cnt++;
                        }
                    } else {
                        echo "<tr><td colspan='7' style='text-align: center; padding: 40px; opacity: 0.5;'>
                                <i class='fas fa-users' style='font-size: 32px; display: block; margin-bottom: 12px;'></i>
                                No users found
                              </td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>