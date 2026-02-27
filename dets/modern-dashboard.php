<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/dbconnection.php');

if (!isset($_SESSION['detsuid']) || strlen($_SESSION['detsuid']) == 0) {
    header('location:modern-index.php');
    exit();
}

$userid = $_SESSION['detsuid'];

if (!isset($_SESSION['username']) || empty($_SESSION['username'])) {
    $user_query = mysqli_query($con, "SELECT FullName FROM tbluser WHERE ID='$userid'");
    if ($user_query && mysqli_num_rows($user_query) > 0) {
        $user_data = mysqli_fetch_array($user_query);
        $_SESSION['username'] = $user_data['FullName'];
        $username = $user_data['FullName'];
    } else {
        $username = "User";
    }
} else {
    $username = $_SESSION['username'];
}

// Safe query helper - uses try/catch for PHP 8.1+ which throws exceptions
function safe_query($con, $sql)
{
    if (!$con)
        return false;
    try {
        return mysqli_query($con, $sql);
    } catch (Exception $e) {
        return false;
    }
}

// Today's Expense
$tdate = date('Y-m-d');
$query_today = safe_query($con, "SELECT SUM(ExpenseCost) as todaysexpense FROM tblexpense WHERE ExpenseDate='$tdate' AND UserId='$userid'");
$result_today = $query_today ? mysqli_fetch_array($query_today) : null;
$today_expense = $result_today['todaysexpense'] ?? 0;

// Yesterday's Expense
$ydate = date('Y-m-d', strtotime("-1 days"));
$query_yesterday = safe_query($con, "SELECT SUM(ExpenseCost) as yesterdayexpense FROM tblexpense WHERE ExpenseDate='$ydate' AND UserId='$userid'");
$result_yesterday = $query_yesterday ? mysqli_fetch_array($query_yesterday) : null;
$yesterday_expense = $result_yesterday['yesterdayexpense'] ?? 0;

// Last 7 Days Expense
$pastdate = date("Y-m-d", strtotime("-7 days"));
$query_week = safe_query($con, "SELECT SUM(ExpenseCost) as weeklyexpense FROM tblexpense WHERE ExpenseDate BETWEEN '$pastdate' AND '$tdate' AND UserId='$userid'");
$result_week = $query_week ? mysqli_fetch_array($query_week) : null;
$week_expense = $result_week['weeklyexpense'] ?? 0;

// Last 30 Days Expense
$monthdate = date("Y-m-d", strtotime("-30 days"));
$query_month = safe_query($con, "SELECT SUM(ExpenseCost) as monthlyexpense FROM tblexpense WHERE ExpenseDate BETWEEN '$monthdate' AND '$tdate' AND UserId='$userid'");
$result_month = $query_month ? mysqli_fetch_array($query_month) : null;
$month_expense = $result_month['monthlyexpense'] ?? 0;

// Current Year Expense
$cyear = date("Y");
$query_year = safe_query($con, "SELECT SUM(ExpenseCost) as yearlyexpense FROM tblexpense WHERE YEAR(ExpenseDate)='$cyear' AND UserId='$userid'");
$result_year = $query_year ? mysqli_fetch_array($query_year) : null;
$year_expense = $result_year['yearlyexpense'] ?? 0;

// Total Expense
$query_total = safe_query($con, "SELECT SUM(ExpenseCost) as totalexpense FROM tblexpense WHERE UserId='$userid'");
$result_total = $query_total ? mysqli_fetch_array($query_total) : null;
$total_expense = $result_total['totalexpense'] ?? 0;

// Category-wise expenses (gracefully handles missing tblexpensecategory)
$query_categories = safe_query($con, "SELECT ec.CategoryName, SUM(e.ExpenseCost) as total 
                                        FROM tblexpense e 
                                        JOIN tblexpensecategory ec ON e.ExpenseCategory = ec.ID 
                                        WHERE e.UserId='$userid' 
                                        GROUP BY e.ExpenseCategory 
                                        ORDER BY total DESC 
                                        LIMIT 5");

// Greeting
$hour = date('H');
if ($hour < 12)
    $greeting = "Good Morning";
elseif ($hour < 17)
    $greeting = "Good Afternoon";
else
    $greeting = "Good Evening";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Money Manager — Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="css/modern-styles.css" rel="stylesheet">
</head>

<body class="dashboard-wrapper">
    <!-- Navbar -->
    <nav class="modern-navbar">
        <div>
            <a href="modern-dashboard.php" class="navbar-brand-modern">
                <i class="fas fa-wallet"></i> Money Manager
            </a>
            <div class="nav-user-section">
                <div class="nav-user-info">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <span><?php echo htmlspecialchars($username); ?></span>
                </div>
                <a href="logout.php" class="nav-logout">
                    <i class="fas fa-arrow-right-from-bracket"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="modern-sidebar">
        <ul class="sidebar-menu">
            <li><a href="modern-dashboard.php" class="active">
                    <i class="fas fa-house"></i> Dashboard
                </a></li>
            <li><a href="modern-add-expense.php">
                    <i class="fas fa-plus-circle"></i> Add Expense
                </a></li>
            <li><a href="manage-expense.php">
                    <i class="fas fa-list-check"></i> Manage Expenses
                </a></li>
            <li><a href="expense-datewise-reports.php">
                    <i class="fas fa-calendar-day"></i> Daily Report
                </a></li>
            <li><a href="expense-monthwise-reports.php">
                    <i class="fas fa-calendar-days"></i> Monthly Report
                </a></li>
            <li><a href="expense-yearwise-reports.php">
                    <i class="fas fa-calendar"></i> Yearly Report
                </a></li>
            <li><a href="user-profile.php">
                    <i class="fas fa-circle-user"></i> My Profile
                </a></li>
            <li><a href="change-password.php">
                    <i class="fas fa-key"></i> Change Password
                </a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <div class="page-header">
            <h1><?php echo $greeting; ?>, <?php echo htmlspecialchars(explode(' ', $username)[0]); ?> 👋</h1>
            <p>Here's your expense overview at a glance</p>
            <div class="greeting-time"><?php echo date('l, F j, Y'); ?></div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card accent-blue">
                <div class="stat-icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <div class="stat-label">Today's Expense</div>
                <div class="stat-value">₹<?php echo number_format($today_expense, 2); ?></div>
            </div>

            <div class="stat-card accent-orange">
                <div class="stat-icon">
                    <i class="fas fa-clock-rotate-left"></i>
                </div>
                <div class="stat-label">Yesterday</div>
                <div class="stat-value">₹<?php echo number_format($yesterday_expense, 2); ?></div>
            </div>

            <div class="stat-card accent-green">
                <div class="stat-icon">
                    <i class="fas fa-calendar-week"></i>
                </div>
                <div class="stat-label">Last 7 Days</div>
                <div class="stat-value">₹<?php echo number_format($week_expense, 2); ?></div>
            </div>

            <div class="stat-card accent-red">
                <div class="stat-icon">
                    <i class="fas fa-calendar-days"></i>
                </div>
                <div class="stat-label">Last 30 Days</div>
                <div class="stat-value">₹<?php echo number_format($month_expense, 2); ?></div>
            </div>

            <div class="stat-card accent-purple">
                <div class="stat-icon">
                    <i class="fas fa-calendar"></i>
                </div>
                <div class="stat-label">This Year</div>
                <div class="stat-value">₹<?php echo number_format($year_expense, 2); ?></div>
            </div>

            <div class="stat-card accent-pink">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-label">All Time Total</div>
                <div class="stat-value">₹<?php echo number_format($total_expense, 2); ?></div>
            </div>
        </div>

        <!-- Category Panel -->
        <div class="content-panel">
            <h2><i class="fas fa-chart-pie"></i> Top Expense Categories</h2>
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Amount</th>
                        <th>Share</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($query_categories && mysqli_num_rows($query_categories) > 0) {
                        while ($row = mysqli_fetch_array($query_categories)) {
                            $percentage = ($total_expense > 0) ? ($row['total'] / $total_expense) * 100 : 0;
                            echo "<tr>";
                            echo "<td><strong>" . htmlspecialchars($row['CategoryName']) . "</strong></td>";
                            echo "<td>₹" . number_format($row['total'], 2) . "</td>";
                            echo "<td>
                                    <span style='font-weight: 600; color: rgb(var(--accent));'>" . number_format($percentage, 1) . "%</span>
                                    <div class='percentage-bar'><div class='percentage-fill' style='width:" . number_format($percentage, 1) . "%'></div></div>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3' style='text-align: center; color: var(--text-tertiary); padding: 40px;'>
                                <i class='fas fa-receipt' style='font-size: 32px; display: block; margin-bottom: 12px; opacity: 0.3;'></i>
                                No expenses recorded yet
                              </td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>