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
$msg = '';

if (isset($_POST['submit'])) {
    $current = md5($_POST['current_password']);
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    // Verify current password
    $check = mysqli_query($con, "SELECT ID FROM tbladmin WHERE ID='$adminid' AND Password='$current'");
    if (mysqli_num_rows($check) == 0) {
        $msg = '<div class="alert-modern alert-danger"><i class="fas fa-exclamation-circle"></i> Current password is incorrect.</div>';
    } elseif ($new !== $confirm) {
        $msg = '<div class="alert-modern alert-danger"><i class="fas fa-exclamation-circle"></i> New passwords do not match.</div>';
    } elseif (strlen($new) < 6) {
        $msg = '<div class="alert-modern alert-danger"><i class="fas fa-exclamation-circle"></i> Password must be at least 6 characters.</div>';
    } else {
        $hashed = md5($new);
        $update = mysqli_query($con, "UPDATE tbladmin SET Password='$hashed' WHERE ID='$adminid'");
        if ($update) {
            $msg = '<div class="alert-modern alert-success"><i class="fas fa-check-circle"></i> Password updated successfully!</div>';
        } else {
            $msg = '<div class="alert-modern alert-danger"><i class="fas fa-exclamation-circle"></i> Failed to update password.</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Money Manager — Change Admin Password</title>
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
            <li><a href="modern-admin-profile.php"><i class="fas fa-user-gear"></i> Profile</a></li>
            <li><a href="modern-admin-change-password.php" class="active"><i class="fas fa-key"></i> Password</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <div class="page-header">
            <h1>Change Password</h1>
            <p>Update your admin account password</p>
        </div>

        <div class="content-panel" style="max-width: 500px;">
            <?php echo $msg; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="current_password"><i class="fas fa-lock"></i> Current Password</label>
                    <input type="password" id="current_password" name="current_password" class="form-control-modern"
                        placeholder="Enter current password" required>
                </div>

                <div class="form-group">
                    <label for="new_password"><i class="fas fa-key"></i> New Password</label>
                    <input type="password" id="new_password" name="new_password" class="form-control-modern"
                        placeholder="Enter new password (min 6 chars)" required minlength="6">
                </div>

                <div class="form-group">
                    <label for="confirm_password"><i class="fas fa-key"></i> Confirm New Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control-modern"
                        placeholder="Re-enter new password" required minlength="6">
                </div>

                <button type="submit" name="submit" class="btn-modern btn-admin" style="width: 100%;">
                    <i class="fas fa-save"></i> Update Password
                </button>
            </form>
        </div>
    </main>
</body>

</html>