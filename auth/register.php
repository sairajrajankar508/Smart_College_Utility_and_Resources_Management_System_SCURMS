<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
include("../config/db.php");
$message = "";
$success = false;
if (isset($_POST['register'])) {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $role_id  = $_POST['role_id'];
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $message = "Email already registered!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO users (name, email, password, role_id) VALUES ('$name', '$email', '$hashed_password', '$role_id')";
        if (mysqli_query($conn, $query)) {
            $message = "Registration successful! You can login now.";
            $success = true;
        } else {
            $message = "Something went wrong!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SCURMS - Register</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; min-height: 100vh; display: flex; background: white; }
        .top-bar { height: 5px; background: #4c51bf; width: 100%; position: fixed; top: 0; left: 0; }
        .left { width: 380px; background: #4c51bf; display: flex; flex-direction: column; justify-content: space-between; padding: 50px 35px; }
        .logo-area { color: white; }
        .logo-area i { font-size: 38px; margin-bottom: 14px; display: block; }
        .logo-area h1 { font-size: 26px; font-weight: bold; margin-bottom: 6px; }
        .logo-area p  { font-size: 13px; opacity: 0.75; line-height: 1.6; }
        .steps-box { color: white; }
        .steps-box .s-title { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; opacity: 0.55; margin-bottom: 14px; }
        .step-item { display: flex; align-items: center; gap: 12px; font-size: 13px; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.12); opacity: 0.85; }
        .step-item:last-child { border-bottom: none; }
        .step-num { width: 24px; height: 24px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: bold; flex-shrink: 0; }
        .bottom-note { font-size: 11px; color: rgba(255,255,255,0.4); }
        .right { flex: 1; display: flex; align-items: center; justify-content: center; padding: 50px 60px; background: #fafafa; }
        .form-box { width: 100%; max-width: 360px; }

        
        .btn-back {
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
        .btn-back:hover { color: #4c51bf; }
        .btn-back i { font-size: 12px; }

        .form-title { font-size: 24px; font-weight: bold; color: #2d3748; margin-bottom: 5px; }
        .form-sub   { font-size: 13px; color: #a0aec0; margin-bottom: 24px; padding-bottom: 20px; border-bottom: 1px solid #e2e8f0; }
        .error-msg { background: #fff5f5; border-left: 3px solid #fc8181; color: #c53030; padding: 10px 14px; border-radius: 4px; font-size: 13px; margin-bottom: 16px; }
        .success-msg { background: #f0fff4; border-left: 3px solid #68d391; color: #276749; padding: 10px 14px; border-radius: 4px; font-size: 13px; margin-bottom: 16px; }
        .input-group { margin-bottom: 16px; }
        .input-group label { display: block; font-size: 13px; font-weight: bold; color: #4a5568; margin-bottom: 6px; }
        .input-wrap { position: relative; }
        .input-wrap i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #a0aec0; font-size: 14px; }
        .input-wrap input, .input-wrap select { width: 100%; padding: 11px 12px 11px 38px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px; outline: none; color: #2d3748; transition: 0.2s; background: white; font-family: Arial, sans-serif; }
        .input-wrap input:focus, .input-wrap select:focus { border-color: #4c51bf; box-shadow: 0 0 0 3px rgba(76,81,191,0.1); }
        .btn-register { width: 100%; padding: 12px; background: #4c51bf; color: white; border: none; border-radius: 6px; font-size: 15px; font-weight: bold; cursor: pointer; transition: 0.2s; margin-top: 6px; font-family: Arial, sans-serif; }
        .btn-register:hover { background: #434190; }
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
    <div class="steps-box">
        <div class="s-title">How to get started</div>
        <div class="step-item"><div class="step-num">1</div> Fill in your details below</div>
        <div class="step-item"><div class="step-num">2</div> Select your role (Faculty / Student)</div>
        <div class="step-item"><div class="step-num">3</div> Login and access your dashboard</div>
    </div>
    <div class="bottom-note">&copy; <?php echo date('Y'); ?> SCURMS. All rights reserved.</div>
</div>

<div class="right">
    <div class="form-box">

        
        <a href="../index.php" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Home
        </a>

        <div class="form-title">Create Account</div>
        <div class="form-sub">Register to access the SCURMS portal</div>

        <?php if ($message != ""): ?>
            <div class="<?= $success ? 'success-msg' : 'error-msg' ?>">
                <i class="fas <?= $success ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i>
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Full Name</label>
                <div class="input-wrap">
                    <i class="fas fa-user"></i>
                    <input type="text" name="name" placeholder="Enter your full name" required>
                </div>
            </div>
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
                    <input type="password" name="password" placeholder="Create a password" required>
                </div>
            </div>
            <div class="input-group">
                <label>Select Role</label>
                <div class="input-wrap">
                    <i class="fas fa-user-tag"></i>
                    <select name="role_id" required>
                        <option value="">-- Select Role --</option>
                        <option value="2">Faculty</option>
                        <option value="3">Student</option>
                    </select>
                </div>
            </div>
            <button type="submit" name="register" class="btn-register">
                <i class="fas fa-user-plus"></i> Register
            </button>
        </form>

        <div class="bottom-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</div>

</body>
</html>