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
$msg = '';

// Add Category
if (isset($_POST['add_category'])) {
    $name = mysqli_real_escape_string($con, $_POST['category_name']);
    $desc = mysqli_real_escape_string($con, $_POST['category_desc']);
    $query = mysqli_query($con, "INSERT INTO tblexpensecategory (CategoryName, CategoryDescription) VALUES ('$name', '$desc')");
    if ($query) {
        $msg = '<div class="alert-modern alert-success"><i class="fas fa-check-circle"></i> Category added successfully!</div>';
    } else {
        $msg = '<div class="alert-modern alert-danger"><i class="fas fa-exclamation-circle"></i> Failed to add category.</div>';
    }
}

// Delete Category
if (isset($_GET['del'])) {
    $delid = intval($_GET['del']);
    mysqli_query($con, "DELETE FROM tblexpensecategory WHERE ID='$delid'");
    header('location:modern-category-management.php');
    exit();
}

// Fetch categories
$categories = mysqli_query($con, "SELECT * FROM tblexpensecategory ORDER BY ID DESC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Money Manager — Category Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="../css/modern-styles.css" rel="stylesheet">
</head>

<body class="dashboard-wrapper admin-wrapper">
    <nav class="modern-navbar admin-navbar">
        <div>
            <a href="modern-admin-dashboard.php" class="navbar-brand-modern">
                <i class="fas fa-shield-halved"></i> Admin Panel
            </a>
            <div class="nav-user-section">
                <div class="nav-user-info">
                    <div class="user-avatar"><i class="fas fa-user-gear"></i></div>
                    <span>
                        <?php echo htmlspecialchars($admin_username); ?>
                    </span>
                </div>
                <a href="admin-logout.php" class="nav-logout">
                    <i class="fas fa-arrow-right-from-bracket"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <aside class="modern-sidebar admin-sidebar">
        <ul class="sidebar-menu">
            <li><a href="modern-admin-dashboard.php"><i class="fas fa-house"></i> Dashboard</a></li>
            <li><a href="modern-category-management.php" class="active"><i class="fas fa-tags"></i> Categories</a></li>
            <li><a href="modern-user-management.php"><i class="fas fa-users"></i> Users</a></li>
            <li><a href="modern-user-report.php"><i class="fas fa-chart-bar"></i> User Report</a></li>
            <li><a href="modern-registered-users-report.php"><i class="fas fa-user-check"></i> Registrations</a></li>
            <li><a href="modern-admin-profile.php"><i class="fas fa-user-gear"></i> Profile</a></li>
            <li><a href="modern-admin-change-password.php"><i class="fas fa-key"></i> Password</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <div class="page-header">
            <h1>Category Management</h1>
            <p>Add, view, and manage expense categories</p>
        </div>

        <?php echo $msg; ?>

        <!-- Add Category Form -->
        <div class="content-panel" style="margin-bottom: 30px;">
            <h2><i class="fas fa-plus-circle"></i> Add New Category</h2>
            <form method="POST" action=""
                style="display: grid; grid-template-columns: 1fr 1fr auto; gap: 16px; align-items: end;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="category_name"><i class="fas fa-tag"></i> Category Name</label>
                    <input type="text" id="category_name" name="category_name" class="form-control-modern"
                        placeholder="e.g. Food & Dining" required>
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="category_desc"><i class="fas fa-align-left"></i> Description</label>
                    <input type="text" id="category_desc" name="category_desc" class="form-control-modern"
                        placeholder="Brief description">
                </div>
                <button type="submit" name="add_category" class="btn-modern btn-admin"
                    style="height: 48px; white-space: nowrap;">
                    <i class="fas fa-plus"></i> Add Category
                </button>
            </form>
        </div>

        <!-- Categories Table -->
        <div class="content-panel">
            <h2><i class="fas fa-list"></i> All Categories (
                <?php echo mysqli_num_rows($categories); ?>)
            </h2>
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category Name</th>
                        <th>Description</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($categories && mysqli_num_rows($categories) > 0) {
                        $cnt = 1;
                        while ($row = mysqli_fetch_array($categories)) {
                            echo "<tr>";
                            echo "<td>" . $cnt . "</td>";
                            echo "<td><strong>" . htmlspecialchars($row['CategoryName']) . "</strong></td>";
                            echo "<td>" . htmlspecialchars($row['CategoryDescription'] ?? '—') . "</td>";
                            echo "<td>" . date('d M Y', strtotime($row['CreationDate'])) . "</td>";
                            echo "<td>
                                    <button class='btn-action btn-delete' onclick=\"if(confirm('Delete this category?')) location.href='modern-category-management.php?del=" . $row['ID'] . "'\">
                                        <i class='fas fa-trash'></i> Delete
                                    </button>
                                  </td>";
                            echo "</tr>";
                            $cnt++;
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align: center; padding: 40px; opacity: 0.5;'>
                                <i class='fas fa-tags' style='font-size: 32px; display: block; margin-bottom: 12px;'></i>
                                No categories found
                              </td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>