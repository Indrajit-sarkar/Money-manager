<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('../includes/dbconnection.php');

if (isset($_POST['login'])) {
    if(!$con) {
        $msg = "Database connection failed. Please check MySQL is running.";
    } else {
        $username = mysqli_real_escape_string($con, $_POST['username']);
        $password = md5($_POST['password']);

        $query = mysqli_query($con, "SELECT ID FROM tbladmin WHERE UserName='$username' AND Password='$password'");
        $ret = mysqli_fetch_array($query);

        if ($ret) {
            $_SESSION['detsaid'] = $ret['ID'];
            $_SESSION['admin_username'] = $username;
            header('location:modern-admin-dashboard.php');
            exit();
        } else {
            $msg = "Invalid username or password!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Money Manager — Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="../css/modern-styles.css" rel="stylesheet">
</head>

<body>
    <div class="mesh-bg">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
    </div>

    <div class="login-container">
        <div class="login-card admin-theme">
            <div class="login-header">
                <div class="login-icon-wrap">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <h1>Admin Panel</h1>
                <p>Money Manager Administration</p>
            </div>

            <div class="login-body">
                <?php if (isset($msg)): ?>
                    <div class="alert-modern alert-danger">
                        <i class="fas fa-exclamation-circle" style="margin-right: 10px;"></i>
                        <?php echo $msg; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="username">
                            <i class="fas fa-user"></i> Username
                        </label>
                        <input type="text" id="username" name="username" class="form-control-modern"
                            placeholder="Enter admin username" required autofocus>
                    </div>

                    <div class="form-group">
                        <label for="password">
                            <i class="fas fa-lock"></i> Password
                        </label>
                        <div class="password-wrap">
                            <input type="password" id="password" name="password" class="form-control-modern"
                                placeholder="Enter admin password" required>
                            <button type="button" class="password-toggle" onclick="togglePassword()">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" name="login" class="btn-modern btn-admin">
                        <i class="fas fa-arrow-right"></i> Admin Sign In
                    </button>
                </form>
            </div>

            <div class="login-footer">
                <a href="../modern-index.php" style="color: var(--text-tertiary); font-size: 13px;">
                    <i class="fas fa-arrow-left"></i> Back to User Login
                </a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const pwd = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                pwd.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        document.querySelectorAll('.btn-modern').forEach(btn => {
            btn.addEventListener('click', function (e) {
                const ripple = document.createElement('span');
                ripple.classList.add('ripple');
                const rect = this.getBoundingClientRect();
                ripple.style.width = ripple.style.height = Math.max(rect.width, rect.height) + 'px';
                ripple.style.left = (e.clientX - rect.left - Math.max(rect.width, rect.height) / 2) + 'px';
                ripple.style.top = (e.clientY - rect.top - Math.max(rect.width, rect.height) / 2) + 'px';
                this.appendChild(ripple);
                setTimeout(() => ripple.remove(), 600);
            });
        });
    </script>
</body>

</html>