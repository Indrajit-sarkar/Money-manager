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

// Get user list for dropdown
$users = mysqli_query($con, "SELECT ID, FullName, Email FROM tbluser ORDER BY FullName");

$expenses = null;
$selected_user = '';
if (isset($_POST['submit'])) {
    $userid = intval($_POST['userid']);
    $selected_user = $userid;
    $expenses = mysqli_query($con, "SELECT e.*, ec.CategoryName FROM tblexpense e LEFT JOIN tblexpensecategory ec ON e.ExpenseCategory = ec.ID WHERE e.UserId='$userid' ORDER BY e.ExpenseDate DESC");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Money Manager — User Report</title>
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
            <li><a href="modern-user-report.php" class="active"><i class="fas fa-chart-bar"></i> User Report</a></li>
            <li><a href="modern-registered-users-report.php"><i class="fas fa-user-check"></i> Registrations</a></li>
            <li><a href="modern-admin-profile.php"><i class="fas fa-user-gear"></i> Profile</a></li>
            <li><a href="modern-admin-change-password.php"><i class="fas fa-key"></i> Password</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <div class="page-header">
            <h1>User Expense Report</h1>
            <p>View detailed expenses for any user</p>
        </div>

        <div class="content-panel" style="margin-bottom: 30px;">
            <h2><i class="fas fa-filter"></i> Select User</h2>
            <form method="POST" action=""
                style="display: grid; grid-template-columns: 1fr auto; gap: 16px; align-items: end;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="userid"><i class="fas fa-user"></i> User</label>
                    <select id="userid" name="userid" class="form-control-modern" required>
                        <option value="">— Select a user —</option>
                        <?php
                        while ($u = mysqli_fetch_array($users)) {
                            $sel = ($selected_user == $u['ID']) ? 'selected' : '';
                            echo "<option value='" . $u['ID'] . "' $sel>" . htmlspecialchars($u['FullName']) . " (" . htmlspecialchars($u['Email']) . ")</option>";
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" name="submit" class="btn-modern btn-admin" style="height: 48px;">
                    <i class="fas fa-search"></i> View Report
                </button>
            </form>
        </div>

        <?php if ($expenses !== null): ?>
            <div class="content-panel">
                <h2><i class="fas fa-receipt"></i> Expense Records (
                    <?php echo mysqli_num_rows($expenses); ?>)
                </h2>
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Item</th>
                            <th>Category</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($expenses) > 0) {
                            $cnt = 1;
                            $total = 0;
                            while ($row = mysqli_fetch_array($expenses)) {
                                $total += $row['ExpenseCost'];
                                echo "<tr>";
                                echo "<td>" . $cnt . "</td>";
                                echo "<td>" . date('d M Y', strtotime($row['ExpenseDate'])) . "</td>";
                                echo "<td><strong>" . htmlspecialchars($row['ExpenseItem']) . "</strong></td>";
                                echo "<td>" . htmlspecialchars($row['CategoryName'] ?? 'Uncategorized') . "</td>";
                                echo "<td>₹" . number_format($row['ExpenseCost'], 2) . "</td>";
                                echo "</tr>";
                                $cnt++;
                            }
                            echo "<tr style='font-weight:700;'><td colspan='4' style='text-align:right;'>Total</td><td>₹" . number_format($total, 2) . "</td></tr>";
                        } else {
                            echo "<tr><td colspan='5' style='text-align: center; padding: 40px; opacity: 0.5;'>
                                <i class='fas fa-receipt' style='font-size: 32px; display: block; margin-bottom: 12px;'></i>
                                No expenses found for this user
                              </td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>
</body>

</html>