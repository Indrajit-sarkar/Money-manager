<?php 
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['login'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = md5($_POST['password']);
    
    $query = mysqli_query($con, "SELECT ID, FullName FROM tbluser WHERE Email='$email' AND Password='$password'");
    $ret = mysqli_fetch_array($query);
    
    if($ret && isset($ret['ID'])) {
        $_SESSION['detsuid'] = $ret['ID'];
        $_SESSION['username'] = $ret['FullName'];
        header('location:modern-dashboard.php');
        exit();
    } else {
        $msg = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Money Manager — Sign In</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="css/modern-styles.css" rel="stylesheet">
</head>
<body>
    <!-- Animated Mesh Background -->
    <div class="mesh-bg">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
    </div>

    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-icon-wrap">
                    <i class="fas fa-wallet"></i>
                </div>
                <h1>Money Manager</h1>
                <p>Track your expenses smartly</p>
            </div>
            
            <div class="login-body">
                <?php if(isset($msg)): ?>
                <div class="alert-modern alert-danger">
                    <i class="fas fa-exclamation-circle" style="margin-right: 10px;"></i>
                    <?php echo $msg; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="email">
                            <i class="fas fa-envelope"></i> Email Address
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               class="form-control-modern" 
                               placeholder="Enter your email" 
                               required 
                               autofocus>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">
                            <i class="fas fa-lock"></i> Password
                        </label>
                        <div class="password-wrap">
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   class="form-control-modern" 
                                   placeholder="Enter your password" 
                                   required>
                            <button type="button" class="password-toggle" onclick="togglePassword()">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-group" style="margin-bottom: 16px;">
                        <a href="forgot-password.php" style="color: rgb(var(--accent)); font-size: 14px; text-decoration: none; font-weight: 500;">
                            <i class="fas fa-key"></i> Forgot Password?
                        </a>
                    </div>
                    
                    <button type="submit" name="login" class="btn-modern btn-primary-modern">
                        <i class="fas fa-arrow-right"></i> Sign In
                    </button>
                </form>
            </div>
            
            <div class="login-footer">
                <p style="margin-bottom: 12px;">Don't have an account?</p>
                <a href="modern-register.php">
                    <i class="fas fa-user-plus"></i> Create Account
                </a>
                <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid rgba(0,0,0,0.06);">
                    <a href="admin/modern-admin-login.php" style="color: var(--text-tertiary); font-size: 13px;">
                        <i class="fas fa-shield-halved"></i> Admin Login
                    </a>
                </div>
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

    // Ripple effect on buttons
    document.querySelectorAll('.btn-modern').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            ripple.classList.add('ripple');
            const rect = this.getBoundingClientRect();
            ripple.style.width = ripple.style.height = Math.max(rect.width, rect.height) + 'px';
            ripple.style.left = (e.clientX - rect.left - Math.max(rect.width, rect.height)/2) + 'px';
            ripple.style.top = (e.clientY - rect.top - Math.max(rect.width, rect.height)/2) + 'px';
            this.appendChild(ripple);
            setTimeout(() => ripple.remove(), 600);
        });
    });
    </script>
</body>
</html>
