<?php
session_start();
include("../config/db.php");
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) { header("Location: ../auth/login.php"); exit(); }
$success=""; $error="";
if (isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = password_hash($_POST['password'],PASSWORD_DEFAULT);
    $check = mysqli_query($conn,"SELECT user_id FROM users WHERE email='$email'");
    if(mysqli_num_rows($check)>0) $error="Email already exists!";
    else { mysqli_query($conn,"INSERT INTO users (name,email,password,role_id) VALUES ('$name','$email','$password',2)"); $success="Faculty member added!"; }
}
if (isset($_GET['delete'])) { $id=(int)$_GET['delete']; mysqli_query($conn,"DELETE FROM users WHERE user_id='$id' AND role_id=2"); header("Location: manage_faculty.php"); exit(); }
$faculty = mysqli_query($conn,"SELECT * FROM users WHERE role_id=2 ORDER BY user_id DESC");
$total = mysqli_num_rows($faculty);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Faculty - SCURMS</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f7f8fc; display: flex; min-height: 100vh; }
        .top-bar { height: 5px; background: #4c51bf; width: 100%; position: fixed; top: 0; left: 0; z-index: 999; }
        .sidebar { width: 240px; background: #2d3748; color: white; display: flex; flex-direction: column; position: fixed; top: 0; left: 0; height: 100vh; z-index: 100; }
        .sidebar-logo { padding: 20px; background: #4c51bf; display: flex; align-items: center; gap: 10px; font-size: 18px; font-weight: bold; letter-spacing: 1px; }
        .sidebar-logo i { font-size: 20px; } .sidebar-logo-wrap { display: flex; flex-direction: column; }
        .sidebar-logo span { font-size: 11px; font-weight: normal; opacity: 0.75; margin-top: 2px; }
        .sidebar-divider { padding: 10px 18px 4px; font-size: 10px; text-transform: uppercase; letter-spacing: 1.5px; color: rgba(255,255,255,0.35); font-weight: bold; }
        .sidebar-menu { list-style: none; padding: 10px 0; flex: 1; overflow-y: auto; }
        .sidebar-menu li a { display: flex; align-items: center; gap: 12px; padding: 11px 20px; color: rgba(255,255,255,0.7); text-decoration: none; font-size: 14px; transition: 0.2s; border-left: 3px solid transparent; }
        .sidebar-menu li a:hover { background: rgba(255,255,255,0.08); color: white; }
        .sidebar-menu li a.active { background: rgba(76,81,191,0.2); color: white; border-left-color: #667eea; font-weight: bold; }
        .sidebar-menu li a i { width: 18px; text-align: center; }
        .sidebar-footer { padding: 16px 20px; border-top: 1px solid rgba(255,255,255,0.1); display: flex; flex-direction: column; gap: 4px; }
        .sidebar-footer a { color: rgba(255,255,255,0.55); text-decoration: none; display: flex; align-items: center; gap: 10px; font-size: 13px; transition: 0.2s; }
        .sidebar-footer a:hover { color: #fc8181; }
        .main-content { margin-left: 240px; padding: 30px; flex: 1; }
        .page-header { margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; }
        .page-header h2 { font-size: 22px; font-weight: bold; color: #2d3748; } .page-header p { color: #718096; font-size: 13px; margin-top: 4px; }
        .table-card { background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); overflow: hidden; margin-bottom: 24px; }
        .table-card-header { padding: 14px 20px; border-bottom: 2px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; background: #f7fafc; }
        .table-card-header h3 { font-size: 15px; color: #2d3748; font-weight: bold; }
        .count-badge { background: #f0f4ff; color: #4c51bf; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        thead th { padding: 12px 18px; text-align: left; background: #f7fafc; color: #4a5568; font-weight: bold; font-size: 13px; border-bottom: 2px solid #e2e8f0; }
        tbody td { padding: 12px 18px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 14px; color: #2d3748; }
        tbody tr:last-child td { border-bottom: none; } tbody tr:hover td { background: #f7fafc; }
        .status-badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block; }
        .status-pending { background: #fffbeb; color: #d69e2e; } .status-approved { background: #f0fff4; color: #276749; }
        .status-rejected { background: #fff5f5; color: #c53030; } .status-open { background: #fffbeb; color: #d69e2e; }
        .status-resolved { background: #f0fff4; color: #276749; }
        .priority-badge { padding: 3px 9px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block; }
        .priority-high { background: #fff5f5; color: #c53030; } .priority-medium { background: #fffbeb; color: #d69e2e; } .priority-low { background: #f0fff4; color: #276749; }
        .role-badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-flex; align-items: center; gap: 5px; }
        .role-student { background: #ebf4ff; color: #3182ce; } .role-faculty { background: #f0fff4; color: #276749; }
        a.approve, a.resolve { padding: 5px 11px; background: #48bb78; color: white; border-radius: 5px; text-decoration: none; font-size: 12px; font-weight: bold; display: inline-flex; align-items: center; gap: 4px; transition: 0.2s; margin-right: 4px; }
        a.reject, a.reject-btn, a.delete-btn { padding: 5px 11px; background: #fc8181; color: white; border-radius: 5px; text-decoration: none; font-size: 12px; font-weight: bold; display: inline-flex; align-items: center; gap: 4px; transition: 0.2s; margin-right: 4px; }
        a.approve:hover, a.resolve:hover { background: #38a169; } a.reject:hover, a.reject-btn:hover, a.delete-btn:hover { background: #e53e3e; }
        .done-text { color: #a0aec0; font-size: 13px; }
        .form-card { background: white; border-radius: 8px; padding: 24px 26px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); margin-bottom: 22px; }
        .form-card h3 { font-size: 15px; color: #2d3748; font-weight: bold; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #e2e8f0; }
        .form-card h3 i { color: #4c51bf; margin-right: 8px; }
        .form-group { margin-bottom: 16px; } .form-group label { display: block; font-size: 13px; font-weight: bold; color: #4a5568; margin-bottom: 6px; }
        .form-group label i { color: #4c51bf; margin-right: 5px; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 6px; font-size: 14px; outline: none; color: #2d3748; background: white; font-family: Arial, sans-serif; transition: 0.2s; }
        .form-group textarea { resize: vertical; min-height: 90px; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: #4c51bf; box-shadow: 0 0 0 3px rgba(76,81,191,0.1); }
        .btn-submit { padding: 11px 20px; background: #4c51bf; color: white; border: none; border-radius: 6px; font-size: 14px; font-weight: bold; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: 0.2s; font-family: Arial, sans-serif; }
        .btn-submit:hover { background: #434190; } .btn-full { width: 100%; justify-content: center; }
        .success-msg { background: #f0fff4; border-left: 3px solid #68d391; color: #276749; padding: 10px 14px; border-radius: 4px; font-size: 13px; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
        .error-msg { background: #fff5f5; border-left: 3px solid #fc8181; color: #c53030; padding: 10px 14px; border-radius: 4px; font-size: 13px; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
        .avatar { width: 32px; height: 32px; border-radius: 50%; background: #4c51bf; color: white; display: inline-flex; align-items: center; justify-content: center; font-size: 13px; font-weight: bold; margin-right: 8px; vertical-align: middle; }
        .layout { display: grid; grid-template-columns: 1fr 2fr; gap: 24px; align-items: start; }
        .empty-state { text-align: center; padding: 40px 20px; color: #a0aec0; }
        .empty-state i { font-size: 36px; margin-bottom: 10px; display: block; color: #e2e8f0; } .empty-state p { font-size: 13px; }
        .divider { border: none; border-top: 1px solid #e2e8f0; margin: 16px 0; }
        .qty-badge { background: #f0f4ff; color: #4c51bf; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
    </style>
</head>
<body>
<div class="top-bar"></div>
<div class="sidebar">
    <div class="sidebar-logo"><i class="fas fa-university"></i><div class="sidebar-logo-wrap">SCURMS<span>Admin Panel</span></div></div>
    <ul class="sidebar-menu">
        <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <div class="sidebar-divider">Bookings</div>
        <li><a href="manage_bookings.php"><i class="fas fa-calendar-check"></i> Manage Bookings</a></li>
        <li><a href="manage_rooms.php"><i class="fas fa-door-open"></i> Manage Rooms</a></li>
        <div class="sidebar-divider">Resources</div>
        <li><a href="manage_equipment.php"><i class="fas fa-tools"></i> Manage Equipment</a></li>
        <li><a href="equipment_requests.php"><i class="fas fa-box"></i> Equipment Requests</a></li>
        <div class="sidebar-divider">Utility</div>
        <li><a href="manage_complaints.php"><i class="fas fa-exclamation-circle"></i> Complaints</a></li>
        <div class="sidebar-divider">Users</div>
        <li><a href="manage_users.php"><i class="fas fa-users"></i> Manage Users</a></li>
        <li><a href="manage_faculty.php" class="active"><i class="fas fa-chalkboard-teacher"></i> Manage Faculty</a></li>
        <li><a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a></li>
    </ul>
    <div class="sidebar-footer">
        
        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>
<div class="main-content">
    <div class="page-header">
        <div><h2>Manage Faculty</h2><p>Add and manage faculty members</p></div>
    </div>
    <div class="layout">
        <div class="form-card">
            <h3><i class="fas fa-user-plus"></i> Add Faculty</h3>
            <?php if($success): ?><div class="success-msg"><i class="fas fa-check-circle"></i> <?= $success ?></div><?php endif; ?>
            <?php if($error): ?><div class="error-msg"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>
            <form method="POST">
                <div class="form-group"><label><i class="fas fa-user"></i> Full Name</label><input type="text" name="name" placeholder="Enter full name" required></div>
                <div class="form-group"><label><i class="fas fa-envelope"></i> Email</label><input type="email" name="email" placeholder="Enter email" required></div>
                <div class="form-group"><label><i class="fas fa-lock"></i> Password</label><input type="password" name="password" placeholder="Set a password" required></div>
                <hr class="divider">
                <button type="submit" name="add" class="btn-submit btn-full"><i class="fas fa-plus"></i> Add Faculty</button>
            </form>
        </div>
        <div class="table-card">
            <div class="table-card-header"><h3><i class="fas fa-chalkboard-teacher"></i> Faculty Members</h3><span class="count-badge"><?= $total ?> Members</span></div>
            <?php if($total>0): ?>
            <table>
                <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Action</th></tr></thead>
                <tbody>
                <?php $i=1; while($row=mysqli_fetch_assoc($faculty)): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><span class="avatar"><?= strtoupper(substr($row['name'],0,1)) ?></span><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><a class="delete-btn" href="?delete=<?= $row['user_id'] ?>" onclick="return confirm('Delete faculty?')"><i class="fas fa-trash"></i> Delete</a></td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?><div class="empty-state"><i class="fas fa-chalkboard-teacher"></i><p>No faculty added yet.</p></div><?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>