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
$adminid = $_SESSION['detsaid'];

$admin = mysqli_query($con, "SELECT * FROM tbladmin WHERE ID='$adminid'");
$admin_data = mysqli_fetch_array($admin);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Money Manager — Admin Profile</title>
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
            <li><a href="modern-registered-users-report.php"><i class="fas fa-user-check"></i> Registrations</a></li>
            <li><a href="modern-admin-profile.php" class="active"><i class="fas fa-user-gear"></i> Profile</a></li>
            <li><a href="modern-admin-change-password.php"><i class="fas fa-key"></i> Password</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <div class="page-header">
            <h1>Admin Profile</h1>
            <p>Your admin account details</p>
        </div>

        <div class="content-panel" style="max-width: 600px;">
            <div style="text-align: center; margin-bottom: 30px;">
                <div
                    style="width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, #ff6b35, #f7931e); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px;">
                    <i class="fas fa-user-shield" style="font-size: 42px; color: #fff;"></i>
                </div>
                <h2 style="margin: 0;">
                    <?php echo htmlspecialchars($admin_data['UserName']); ?>
                </h2>
                <p style="opacity: 0.6;">Administrator</p>
            </div>

            <div style="display: grid; gap: 16px;">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Username</label>
                    <input type="text" class="form-control-modern"
                        value="<?php echo htmlspecialchars($admin_data['UserName']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="text" class="form-control-modern"
                        value="<?php echo htmlspecialchars($admin_data['Email'] ?? 'Not set'); ?>" readonly>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-calendar"></i> Account Created</label>
                    <input type="text" class="form-control-modern"
                        value="<?php echo date('d M Y, h:i A', strtotime($admin_data['AdminRegdate'])); ?>" readonly>
                </div>
            </div>

            <div style="margin-top: 24px; text-align: center;">
                <a href="modern-admin-change-password.php" class="btn-modern btn-admin"
                    style="display: inline-block; text-decoration: none;">
                    <i class="fas fa-key"></i> Change Password
                </a>
            </div>
        </div>
    </main>
</body>

</html>