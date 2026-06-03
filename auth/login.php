<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
include("../config/db.php");
$error = "";
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['name']    = $row['name'];
            $_SESSION['email']   = $row['email'];
            $_SESSION['role_id'] = $row['role_id'];
            if ($row['role_id'] == 1) header("Location: ../admin/dashboard.php");
            elseif ($row['role_id'] == 2) header("Location: ../faculty/dashboard.php");
            else header("Location: ../student/dashboard.php");
            exit;
        } else { $error = "Invalid Password!"; }
    } else { $error = "User not found!"; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SCURMS - Login</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            background: white;
        }
        .top-bar { height: 5px; background: #4c51bf; width: 100%; position: fixed; top: 0; left: 0; }

        
        .left {
            width: 380px;
            background: #4c51bf;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 50px 35px;
        }
        .logo-area { color: white; }
        .logo-area i { font-size: 38px; margin-bottom: 14px; display: block; }
        .logo-area h1 { font-size: 26px; font-weight: bold; margin-bottom: 6px; }
        .logo-area p  { font-size: 13px; opacity: 0.75; line-height: 1.6; margin-bottom: 20px; }

        
        .btn-back-left {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            background: rgba(255,255,255,0.15);
            color: white;
            border: 1.5px solid rgba(255,255,255,0.35);
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-family: Arial, sans-serif;
            transition: 0.2s;
            width: fit-content;
        }
        .btn-back-left:hover { background: rgba(255,255,255,0.25); border-color: rgba(255,255,255,0.6); }

        .feature-box { color: white; }
        .feature-box .f-title { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; opacity: 0.55; margin-bottom: 14px; }
        .feature-item {
            display: flex; align-items: center; gap: 10px;
            font-size: 13px; padding: 10px 0;
            border-bottom: 1px solid rgba(255,255,255,0.12);
            opacity: 0.85;
        }
        .feature-item:last-child { border-bottom: none; }
        .feature-item i { width: 18px; text-align: center; }
        .bottom-note { font-size: 11px; color: rgba(255,255,255,0.4); }

        
        .right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 60px;
            background: #fafafa;
        }
        .form-box { width: 100%; max-width: 360px; }

        
        .btn-back-right {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #718096;
            text-decoration: none;
            font-size: 13px;
            font-family: Arial, sans-serif;
            margin-bottom: 22px;
            transition: 0.2s;
        }
        .btn-back-right:hover { color: #4c51bf; }
        .btn-back-right i { font-size: 12px; }

        .form-title { font-size: 24px; font-weight: bold; color: #2d3748; margin-bottom: 5px; }
        .form-sub   { font-size: 13px; color: #a0aec0; margin-bottom: 28px; padding-bottom: 22px; border-bottom: 1px solid #e2e8f0; }
        .error-msg  { background: #fff5f5; border-left: 3px solid #fc8181; color: #c53030; padding: 10px 14px; border-radius: 4px; font-size: 13px; margin-bottom: 18px; }
        .input-group { margin-bottom: 18px; }
        .input-group label { display: block; font-size: 13px; font-weight: bold; color: #4a5568; margin-bottom: 6px; }
        .input-wrap { position: relative; }
        .input-wrap i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #a0aec0; font-size: 14px; }
        .input-wrap input { width: 100%; padding: 11px 12px 11px 38px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px; outline: none; color: #2d3748; transition: 0.2s; background: white; font-family: Arial, sans-serif; }
        .input-wrap input:focus { border-color: #4c51bf; box-shadow: 0 0 0 3px rgba(76,81,191,0.1); }
        .btn-login { width: 100%; padding: 12px; background: #4c51bf; color: white; border: none; border-radius: 6px; font-size: 15px; font-weight: bold; cursor: pointer; transition: 0.2s; margin-top: 6px; font-family: Arial, sans-serif; }
        .btn-login:hover { background: #434190; }
        .bottom-link { text-align: center; margin-top: 18px; font-size: 13px; color: #718096; }
        .bottom-link a { color: #4c51bf; text-decoration: none; font-weight: bold; }
        .bottom-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="top-bar"></div>


<div class="left">
    <div class="logo-area">
        <i class="fas fa-university"></i>
        <h1>SCURMS</h1>
        <p>Smart College Utility &amp; Resources Management System</p>
    </div>
    <div class="feature-box">
        <div class="f-title">What you can do</div>
        <div class="feature-item"><i class="fas fa-door-open"></i> Book Rooms &amp; Halls</div>
        <div class="feature-item"><i class="fas fa-tools"></i> Request Equipment</div>
        <div class="feature-item"><i class="fas fa-exclamation-circle"></i> Submit Complaints</div>
        <div class="feature-item"><i class="fas fa-chart-bar"></i> View Reports</div>
    </div>
    <div class="bottom-note">&copy; <?php echo date('Y'); ?> SCURMS. All rights reserved.</div>
</div>


<div class="right">
    <div class="form-box">

        
        <a href="../index.php" class="btn-back-right">
            <i class="fas fa-arrow-left"></i> Back to Home
        </a>

        <div class="form-title">Welcome Back!</div>
        <div class="form-sub">Login to access your dashboard</div>

        <?php if ($error): ?><div class="error-msg"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Email Address</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>
            </div>
            <div class="input-group">
                <label>Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
            </div>
            <button type="submit" name="login" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>

        <div class="bottom-link">Don't have an account? <a href="register.php">Register here</a></div>

    </div>
</div>

</body>
</html>