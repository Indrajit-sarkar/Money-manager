<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (strlen($_SESSION['detsuid']) == 0) {
    header('location:modern-index.php');
    exit();
}

$userid = $_SESSION['detsuid'];
$username = $_SESSION['username'];

if (isset($_POST['submit'])) {
    $dateexpense = mysqli_real_escape_string($con, $_POST['dateexpense']);
    $item = mysqli_real_escape_string($con, $_POST['item']);
    $costitem = mysqli_real_escape_string($con, $_POST['costitem']);
    $category = mysqli_real_escape_string($con, $_POST['category']);
    $note = mysqli_real_escape_string($con, $_POST['note']);

    $query = mysqli_query($con, "INSERT INTO tblexpense(UserId, ExpenseDate, ExpenseItem, ExpenseCost, ExpenseCategory, NoteDate) 
                                  VALUES('$userid', '$dateexpense', '$item', '$costitem', '$category', '$note')");

    if ($query) {
        $success = "Expense added successfully!";
    } else {
        $msg = "Something went wrong. Please try again!";
    }
}

$categories_query = mysqli_query($con, "SELECT * FROM tblexpensecategory ORDER BY CategoryName ASC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Money Manager — Add Expense</title>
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
            <li><a href="modern-dashboard.php">
                    <i class="fas fa-house"></i> Dashboard
                </a></li>
            <li><a href="modern-add-expense.php" class="active">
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
            <h1><i class="fas fa-plus-circle" style="color: rgb(var(--accent));"></i> Add New Expense</h1>
            <p>Record your expense details below</p>
        </div>

        <div class="form-panel">
            <?php if (isset($msg)): ?>
                <div class="alert-modern alert-danger">
                    <i class="fas fa-exclamation-circle" style="margin-right: 10px;"></i>
                    <?php echo $msg; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($success)): ?>
                <div class="alert-modern alert-success">
                    <i class="fas fa-check-circle" style="margin-right: 10px;"></i>
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="dateexpense">
                        <i class="fas fa-calendar"></i> Expense Date
                    </label>
                    <input type="date" id="dateexpense" name="dateexpense" class="form-control-modern"
                        value="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <div class="form-group">
                    <label for="item">
                        <i class="fas fa-bag-shopping"></i> Expense Item
                    </label>
                    <input type="text" id="item" name="item" class="form-control-modern"
                        placeholder="e.g., Groceries, Fuel, Restaurant" required>
                </div>

                <div class="form-group">
                    <label for="costitem">
                        <i class="fas fa-indian-rupee-sign"></i> Amount
                    </label>
                    <input type="number" id="costitem" name="costitem" class="form-control-modern"
                        placeholder="Enter amount" step="0.01" min="0" required>
                </div>

                <div class="form-group">
                    <label for="category">
                        <i class="fas fa-tags"></i> Category
                    </label>
                    <select id="category" name="category" class="form-control-modern" required>
                        <option value="">Select Category</option>
                        <?php
                        while ($cat = mysqli_fetch_array($categories_query)) {
                            echo "<option value='" . $cat['ID'] . "'>" . htmlspecialchars($cat['CategoryName']) . "</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="note">
                        <i class="fas fa-note-sticky"></i> Note (Optional)
                    </label>
                    <textarea id="note" name="note" class="form-control-modern" rows="4"
                        placeholder="Add any additional notes about this expense"></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" name="submit" class="btn-modern btn-primary-modern">
                        <i class="fas fa-check"></i> Save Expense
                    </button>
                    <button type="reset" class="btn-modern btn-secondary-modern">
                        <i class="fas fa-rotate-left"></i> Reset
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>

</html>