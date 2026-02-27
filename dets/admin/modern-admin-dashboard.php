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

// Total Users
$query_users = mysqli_query($con, "SELECT COUNT(*) as total FROM tbluser");
$result_users = mysqli_fetch_array($query_users);
$total_users = $result_users['total'];

// Total Categories
$query_categories = mysqli_query($con, "SELECT COUNT(*) as total FROM tblexpensecategory");
$result_categories = mysqli_fetch_array($query_categories);
$total_categories = $result_categories['total'];

// Total Expenses (All Users)
$query_expenses = mysqli_query($con, "SELECT COUNT(*) as total, SUM(ExpenseCost) as amount FROM tblexpense");
$result_expenses = mysqli_fetch_array($query_expenses);
$total_expense_count = $result_expenses['total'];
$total_expense_amount = $result_expenses['amount'] ?? 0;

// Today's Registrations
$tdate = date('Y-m-d');
$query_today_reg = mysqli_query($con, "SELECT COUNT(*) as total FROM tbluser WHERE DATE(RegDate)='$tdate'");
$result_today_reg = mysqli_fetch_array($query_today_reg);
$today_registrations = $result_today_reg['total'];

// Recent Users
$query_recent_users = mysqli_query($con, "SELECT * FROM tbluser ORDER BY RegDate DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Money Manager — Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="../css/modern-styles.css" rel="stylesheet">
</head>

<body class="dashboard-wrapper admin-wrapper">
    <!-- Navbar -->
    <nav class="modern-navbar admin-navbar">
        <div>
            <a href="modern-admin-dashboard.php" class="navbar-brand-modern">
                <i class="fas fa-shield-halved"></i> Admin Panel
            </a>
            <div class="nav-user-section">
                <div class="nav-user-info">
                    <div class="user-avatar">
                        <i class="fas fa-user-gear"></i>
                    </div>
                    <span><?php echo htmlspecialchars($admin_username); ?></span>
                </div>
                <a href="admin-logout.php" class="nav-logout">
                    <i class="fas fa-arrow-right-from-bracket"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="modern-sidebar admin-sidebar">
        <ul class="sidebar-menu">
            <li><a href="modern-admin-dashboard.php" class="active">
                    <i class="fas fa-house"></i> Dashboard
                </a></li>
            <li><a href="modern-category-management.php">
                    <i class="fas fa-tags"></i> Categories
                </a></li>
            <li><a href="modern-user-management.php">
                    <i class="fas fa-users"></i> Users
                </a></li>
            <li><a href="modern-user-report.php">
                    <i class="fas fa-chart-bar"></i> User Report
                </a></li>
            <li><a href="modern-registered-users-report.php">
                    <i class="fas fa-user-check"></i> Registrations
                </a></li>
            <li><a href="modern-admin-profile.php">
                    <i class="fas fa-user-gear"></i> Profile
                </a></li>
            <li><a href="modern-admin-change-password.php">
                    <i class="fas fa-key"></i> Password
                </a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="page-header">
            <h1>Admin Dashboard</h1>
            <p>System overview and statistics</p>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card accent-blue">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-label">Total Users</div>
                <div class="stat-value"><?php echo $total_users; ?></div>
                <div class="stat-change">
                    <i class="fas fa-user-plus"></i> <?php echo $today_registrations; ?> new today
                </div>
            </div>

            <div class="stat-card accent-green">
                <div class="stat-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <div class="stat-label">Categories</div>
                <div class="stat-value"><?php echo $total_categories; ?></div>
            </div>

            <div class="stat-card accent-orange">
                <div class="stat-icon">
                    <i class="fas fa-receipt"></i>
                </div>
                <div class="stat-label">Total Expenses</div>
                <div class="stat-value"><?php echo $total_expense_count; ?></div>
            </div>

            <div class="stat-card accent-red">
                <div class="stat-icon">
                    <i class="fas fa-indian-rupee-sign"></i>
                </div>
                <div class="stat-label">Total Amount</div>
                <div class="stat-value">₹<?php echo number_format($total_expense_amount, 2); ?></div>
            </div>
        </div>

        <!-- Recent Registrations -->
        <div class="content-panel">
            <h2><i class="fas fa-clock-rotate-left"></i> Recent Registrations</h2>
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($query_recent_users && mysqli_num_rows($query_recent_users) > 0) {
                        $cnt = 1;
                        while ($row = mysqli_fetch_array($query_recent_users)) {
                            echo "<tr>";
                            echo "<td>" . $cnt . "</td>";
                            echo "<td><strong>" . htmlspecialchars($row['FullName']) . "</strong></td>";
                            echo "<td>" . htmlspecialchars($row['Email']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['MobileNumber']) . "</td>";
                            echo "<td>" . date('d M Y', strtotime($row['RegDate'])) . "</td>";
                            echo "<td>
                                    <button class='btn-action btn-view' onclick=\"location.href='view-user-expenses.php?userid=" . $row['ID'] . "'\">
                                        <i class='fas fa-eye'></i> View
                                    </button>
                                    <button class='btn-action btn-edit' onclick=\"location.href='edit-user.php?userid=" . $row['ID'] . "'\">
                                        <i class='fas fa-pen'></i> Edit
                                    </button>
                                  </td>";
                            echo "</tr>";
                            $cnt++;
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align: center; color: rgba(255,255,255,0.4); padding: 40px;'>
                                <i class='fas fa-users' style='font-size: 32px; display: block; margin-bottom: 12px; opacity: 0.3;'></i>
                                No users registered yet
                              </td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>