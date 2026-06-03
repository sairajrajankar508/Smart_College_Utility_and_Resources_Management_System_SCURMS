<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id  = $_SESSION['user_id'];
$role_id  = $_SESSION['role_id'];
$success  = "";
$error    = "";


$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE user_id='$user_id'"));


if (isset($_POST['update_profile'])) {
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $check = mysqli_query($conn, "SELECT user_id FROM users WHERE email='$email' AND user_id != '$user_id'");
    if (mysqli_num_rows($check) > 0) {
        $error = "This email is already used by another account.";
    } else {
        mysqli_query($conn, "UPDATE users SET name='$name', email='$email' WHERE user_id='$user_id'");
        $_SESSION['name'] = $name;
        $user['name']  = $name;
        $user['email'] = $email;
        $success = "Profile updated successfully!";
    }
}


if (isset($_POST['change_password'])) {
    $current  = $_POST['current_password'];
    $new      = $_POST['new_password'];
    $confirm  = $_POST['confirm_password'];

    if (!password_verify($current, $user['password'])) {
        $error = "Current password is incorrect.";
    } elseif (strlen($new) < 6) {
        $error = "New password must be at least 6 characters.";
    } elseif ($new !== $confirm) {
        $error = "New passwords do not match.";
    } else {
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password='$hashed' WHERE user_id='$user_id'");
        $success = "Password changed successfully!";
    }
}


$role_labels = [1 => "Admin", 2 => "Faculty", 3 => "Student"];
$role_colors = [1 => "#4c51bf", 2 => "#b7500a", 3 => "#2d6a5f"];
$role_name   = $role_labels[$role_id];


$dashboards  = [1 => "../admin/dashboard.php", 2 => "../faculty/dashboard.php", 3 => "../student/dashboard.php"];
$dash_link   = $dashboards[$role_id];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile - SCURMS</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f7f8fc; min-height: 100vh; display: flex; align-items: flex-start; justify-content: center; padding: 40px 20px; }

        .top-bar { height: 5px; background: <?= $role_colors[$role_id] ?>; width: 100%; position: fixed; top: 0; left: 0; z-index: 999; }

        .container { width: 100%; max-width: 700px; margin-top: 10px; }

        .back-link { display: inline-flex; align-items: center; gap: 8px; color: #718096; text-decoration: none; font-size: 13px; margin-bottom: 20px; transition: 0.2s; }
        .back-link:hover { color: <?= $role_colors[$role_id] ?>; }

        
        .profile-header { background: white; border-radius: 10px; padding: 28px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.07); margin-bottom: 20px; display: flex; align-items: center; gap: 20px; border-top: 4px solid <?= $role_colors[$role_id] ?>; }

        .avatar-big { width: 72px; height: 72px; border-radius: 50%; background: <?= $role_colors[$role_id] ?>; color: white; display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: bold; flex-shrink: 0; }

        .profile-info h2 { font-size: 20px; font-weight: bold; color: #2d3748; margin-bottom: 4px; }
        .profile-info p  { font-size: 13px; color: #718096; }

        .role-badge { display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; margin-top: 8px; background: <?= $role_colors[$role_id] ?>20; color: <?= $role_colors[$role_id] ?>; }

        
        .card { background: white; border-radius: 10px; padding: 26px 28px; box-shadow: 0 2px 10px rgba(0,0,0,0.07); margin-bottom: 20px; }

        .card-title { font-size: 15px; font-weight: bold; color: #2d3748; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 8px; }
        .card-title i { color: <?= $role_colors[$role_id] ?>; }

        
        .success-msg { background: #f0fff4; border-left: 3px solid #68d391; color: #276749; padding: 10px 14px; border-radius: 4px; font-size: 13px; margin-bottom: 18px; display: flex; align-items: center; gap: 8px; }
        .error-msg   { background: #fff5f5; border-left: 3px solid #fc8181; color: #c53030; padding: 10px 14px; border-radius: 4px; font-size: 13px; margin-bottom: 18px; display: flex; align-items: center; gap: 8px; }

        
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 13px; font-weight: bold; color: #4a5568; margin-bottom: 6px; }
        .form-group label i { color: <?= $role_colors[$role_id] ?>; margin-right: 5px; }
        .form-group input { width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px; outline: none; color: #2d3748; background: white; font-family: Arial, sans-serif; transition: 0.2s; }
        .form-group input:focus { border-color: <?= $role_colors[$role_id] ?>; box-shadow: 0 0 0 3px <?= $role_colors[$role_id] ?>20; }
        .form-group input[readonly] { background: #f7fafc; color: #a0aec0; cursor: not-allowed; }

        .divider { border: none; border-top: 1px solid #e2e8f0; margin: 18px 0; }

        .btn-submit { padding: 11px 24px; background: <?= $role_colors[$role_id] ?>; color: white; border: none; border-radius: 6px; font-size: 14px; font-weight: bold; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: 0.2s; font-family: Arial, sans-serif; }
        .btn-submit:hover { opacity: 0.88; }
    </style>
</head>
<body>
<div class="top-bar"></div>

<div class="container">

    <a href="<?= $dash_link ?>" class="back-link">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>

    
    <div class="profile-header">
        <div class="avatar-big"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
        <div class="profile-info">
            <h2><?= htmlspecialchars($user['name']) ?></h2>
            <p><?= htmlspecialchars($user['email']) ?></p>
            <span class="role-badge"><i class="fas fa-user-shield"></i> <?= $role_name ?></span>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="success-msg"><i class="fas fa-check-circle"></i> <?= $success ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="error-msg"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
    <?php endif; ?>

    
    <div class="card">
        <div class="card-title"><i class="fas fa-user-edit"></i> Edit Profile</div>
        <form method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Full Name</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email Address</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label><i class="fas fa-user-tag"></i> Role</label>
                <input type="text" value="<?= $role_name ?>" readonly>
            </div>
            <hr class="divider">
            <button type="submit" name="update_profile" class="btn-submit">
                <i class="fas fa-save"></i> Save Changes
            </button>
        </form>
    </div>

    
    <div class="card">
        <div class="card-title"><i class="fas fa-lock"></i> Change Password</div>
        <form method="POST">
            <div class="form-group">
                <label><i class="fas fa-key"></i> Current Password</label>
                <input type="password" name="current_password" placeholder="Enter current password" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> New Password</label>
                    <input type="password" name="new_password" placeholder="Min 6 characters" required>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Confirm Password</label>
                    <input type="password" name="confirm_password" placeholder="Repeat new password" required>
                </div>
            </div>
            <hr class="divider">
            <button type="submit" name="change_password" class="btn-submit">
                <i class="fas fa-key"></i> Change Password
            </button>
        </form>
    </div>

</div>
</body>
</html>