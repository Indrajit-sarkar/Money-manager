<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (isset($_POST['submit'])) {
    $fname = mysqli_real_escape_string($con, $_POST['fullname']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $mobile = mysqli_real_escape_string($con, $_POST['mobile']);
    $password = md5($_POST['password']);

    $check_query = mysqli_query($con, "SELECT Email FROM tbluser WHERE Email='$email'");
    if (mysqli_num_rows($check_query) > 0) {
        $msg = "Email already registered!";
    } else {
        $query = mysqli_query($con, "INSERT INTO tbluser(FullName, Email, MobileNumber, Password) VALUES('$fname', '$email', '$mobile', '$password')");
        if ($query) {
            $success = "Registration successful! You can now login.";
        } else {
            $msg = "Something went wrong. Please try again!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Money Manager — Create Account</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="css/modern-styles.css" rel="stylesheet">
</head>

<body>
    <div class="mesh-bg">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
    </div>

    <div class="login-container">
        <div class="login-card" style="max-width: 500px;">
            <div class="login-header">
                <div class="login-icon-wrap">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h1>Create Account</h1>
                <p>Join Money Manager today</p>
            </div>

            <div class="login-body">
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
                        <label for="fullname">
                            <i class="fas fa-user"></i> Full Name
                        </label>
                        <input type="text" id="fullname" name="fullname" class="form-control-modern"
                            placeholder="Enter your full name" required autofocus>
                    </div>

                    <div class="form-group">
                        <label for="email">
                            <i class="fas fa-envelope"></i> Email Address
                        </label>
                        <input type="email" id="email" name="email" class="form-control-modern"
                            placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <label for="mobile">
                            <i class="fas fa-phone"></i> Mobile Number
                        </label>
                        <input type="tel" id="mobile" name="mobile" class="form-control-modern"
                            placeholder="Enter your mobile number" pattern="[0-9]{10}" maxlength="10" required>
                    </div>

                    <div class="form-group">
                        <label for="password">
                            <i class="fas fa-lock"></i> Password
                        </label>
                        <div class="password-wrap">
                            <input type="password" id="password" name="password" class="form-control-modern"
                                placeholder="Create a strong password" minlength="6" required>
                            <button type="button" class="password-toggle" onclick="togglePassword()">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" name="submit" class="btn-modern btn-primary-modern">
                        <i class="fas fa-user-plus"></i> Create Account
                    </button>
                </form>
            </div>

            <div class="login-footer">
                <p style="margin-bottom: 12px;">Already have an account?</p>
                <a href="modern-index.php">
                    <i class="fas fa-arrow-right"></i> Sign In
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