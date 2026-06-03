<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$name    = $_SESSION['name'];

$total_bookings   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM bookings WHERE user_id='$user_id'"))[0];
$pending_bookings = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM bookings WHERE user_id='$user_id' AND status='Pending'"))[0];
$total_equipment  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM equipment_bookings WHERE user_id='$user_id'"))[0];
$total_complaints = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM complaints WHERE user_id='$user_id'"))[0];

$recent = mysqli_query($conn, "
    SELECT b.booking_date, b.time_slot, b.status, r.room_name
    FROM bookings b
    JOIN rooms r ON b.room_id = r.room_id
    WHERE b.user_id='$user_id'
    ORDER BY b.booking_id DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Faculty Dashboard - SCURMS</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #fdf6f0; display: flex; min-height: 100vh; }

        .top-bar { height: 5px; background: #b7500a; width: 100%; position: fixed; top: 0; left: 0; z-index: 999; }

        .sidebar { width: 240px; background: #3b2010; color: white; display: flex; flex-direction: column; position: fixed; top: 0; left: 0; height: 100vh; z-index: 100; }
        .sidebar-logo { padding: 20px; background: #b7500a; display: flex; align-items: center; gap: 10px; font-size: 18px; font-weight: bold; letter-spacing: 1px; }
        .sidebar-logo i { font-size: 20px; }
        .sidebar-logo-wrap { display: flex; flex-direction: column; }
        .sidebar-logo span { font-size: 11px; font-weight: normal; opacity: 0.75; margin-top: 2px; }
        .sidebar-menu { list-style: none; padding: 10px 0; flex: 1; overflow-y: auto; }
        .sidebar-menu li a { display: flex; align-items: center; gap: 12px; padding: 11px 20px; color: rgba(255,255,255,0.7); text-decoration: none; font-size: 14px; transition: 0.2s; border-left: 3px solid transparent; }
        .sidebar-menu li a:hover { background: rgba(255,255,255,0.08); color: white; }
        .sidebar-menu li a.active { background: rgba(183,80,10,0.25); color: white; border-left-color: #e07a3a; font-weight: bold; }
        .sidebar-menu li a i { width: 18px; text-align: center; }
        .sidebar-divider { padding: 10px 18px 4px; font-size: 10px; text-transform: uppercase; letter-spacing: 1.5px; color: rgba(255,255,255,0.35); font-weight: bold; }
        .sidebar-footer { padding: 16px 20px; border-top: 1px solid rgba(255,255,255,0.1); display: flex; flex-direction: column; gap: 4px; }
        .sidebar-footer a { color: rgba(255,255,255,0.55); text-decoration: none; display: flex; align-items: center; gap: 10px; font-size: 13px; transition: 0.2s; }
        .sidebar-footer a:hover { color: #fc8181; }

        .main-content { margin-left: 240px; padding: 30px; flex: 1; }

        .welcome-bar { background: white; border-radius: 8px; padding: 20px 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; border-left: 4px solid #b7500a; }
        .welcome-bar h2 { font-size: 20px; font-weight: bold; color: #2d3748; }
        .welcome-bar p  { font-size: 13px; color: #718096; margin-top: 3px; }
        .welcome-bar i  { font-size: 32px; color: #b7500a; opacity: 0.7; }

        .cards { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
        .card { background: white; border-radius: 8px; padding: 20px 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); display: flex; align-items: center; gap: 14px; border-left: 4px solid #b7500a; transition: 0.2s; }
        .card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .card-icon { width: 46px; height: 46px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
        .icon-main   { background: #fff0e6; color: #b7500a; }
        .icon-yellow { background: #fffbeb; color: #d69e2e; }
        .icon-green  { background: #f0fff4; color: #276749; }
        .icon-purple { background: #faf5ff; color: #6b46c1; }
        .card-info h3 { font-size: 24px; font-weight: bold; color: #2d3748; }
        .card-info p  { font-size: 12px; color: #718096; margin-top: 2px; }

        .bottom-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; }

        .table-card { background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); overflow: hidden; }
        .table-card-header { padding: 14px 20px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; background: #f7fafc; }
        .table-card-header h3 { font-size: 15px; color: #2d3748; font-weight: bold; }
        .count-badge { background: #fff0e6; color: #b7500a; padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }

        table { width: 100%; border-collapse: collapse; }
        thead th { padding: 11px 18px; text-align: left; background: #f7fafc; color: #4a5568; font-weight: bold; font-size: 13px; border-bottom: 1px solid #e2e8f0; }
        tbody td { padding: 12px 18px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 14px; color: #2d3748; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #f7fafc; }

        .status-badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block; }
        .status-pending  { background: #fffbeb; color: #d69e2e; }
        .status-approved { background: #f0fff4; color: #276749; }
        .status-rejected { background: #fff5f5; color: #c53030; }

        .quick-links-card { background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); overflow: hidden; }
        .quick-links-card .card-header { padding: 14px 20px; border-bottom: 1px solid #e2e8f0; background: #f7fafc; }
        .quick-links-card .card-header h3 { font-size: 15px; color: #2d3748; font-weight: bold; }
        .quick-links-wrap { padding: 14px; }
        .quick-link-btn { display: flex; align-items: center; gap: 12px; padding: 11px 14px; background: #f7fafc; border-radius: 6px; text-decoration: none; color: #2d3748; font-size: 13px; font-weight: bold; border-left: 3px solid #b7500a; transition: 0.2s; margin-bottom: 8px; }
        .quick-link-btn:last-child { margin-bottom: 0; }
        .quick-link-btn:hover { background: #fff0e6; transform: translateX(3px); }
        .quick-link-btn i { color: #b7500a; font-size: 15px; width: 18px; text-align: center; }
        .quick-link-btn p { font-size: 11px; color: #a0aec0; font-weight: normal; margin-top: 2px; }

        .empty-state { text-align: center; padding: 30px 20px; color: #a0aec0; }
        .empty-state i { font-size: 32px; margin-bottom: 8px; display: block; color: #e2e8f0; }
        .empty-state p { font-size: 13px; }
    </style>
</head>
<body>
<div class="top-bar"></div>
<div class="sidebar">
    <div class="sidebar-logo">
        <i class="fas fa-chalkboard-teacher"></i>
        <div class="sidebar-logo-wrap">SCURMS <span>Faculty Panel</span></div>
    </div>
    <ul class="sidebar-menu">
        <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
        <div class="sidebar-divider">Rooms</div>
        <li><a href="book_room.php"><i class="fas fa-calendar-plus"></i> Book Room</a></li>
        <li><a href="my_bookings.php"><i class="fas fa-list-alt"></i> My Bookings</a></li>
        <div class="sidebar-divider">Equipment</div>
        <li><a href="book_equipment.php"><i class="fas fa-tools"></i> Book Equipment</a></li>
        <li><a href="my_equipment.php"><i class="fas fa-box"></i> My Equipment</a></li>
        <div class="sidebar-divider">Utility</div>
        <li><a href="complaint.php"><i class="fas fa-exclamation-circle"></i> Complaint</a></li>
    </ul>
    <div class="sidebar-footer">
        
        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>
<div class="main-content">

    <div class="welcome-bar">
        <div>
            <h2>Welcome, <?= htmlspecialchars($name) ?>!</h2>
            <p>Here is your activity summary</p>
        </div>
        <a href="../auth/profile.php" style="display:inline-flex; align-items:center; gap:9px; padding:10px 20px; background:white; color:#b7500a; border:2px solid #b7500a; border-radius:8px; text-decoration:none; font-size:13px; font-weight:bold; box-shadow:0 2px 6px rgba(0,0,0,0.07); transition:0.2s;" onmouseover="this.style.background='#b7500a';this.style.color='white'" onmouseout="this.style.background='white';this.style.color='#b7500a'">
            <i class="fas fa-user-circle" style="font-size:16px;"></i> My Profile
        </a>
    </div>

    <div class="cards">
        <div class="card">
            <div class="card-icon icon-main"><i class="fas fa-calendar-alt"></i></div>
            <div class="card-info"><h3><?= $total_bookings ?></h3><p>Total Bookings</p></div>
        </div>
        <div class="card">
            <div class="card-icon icon-yellow"><i class="fas fa-clock"></i></div>
            <div class="card-info"><h3><?= $pending_bookings ?></h3><p>Pending</p></div>
        </div>
        <div class="card">
            <div class="card-icon icon-green"><i class="fas fa-tools"></i></div>
            <div class="card-info"><h3><?= $total_equipment ?></h3><p>Equipment Requests</p></div>
        </div>
        <div class="card">
            <div class="card-icon icon-purple"><i class="fas fa-exclamation-circle"></i></div>
            <div class="card-info"><h3><?= $total_complaints ?></h3><p>Complaints</p></div>
        </div>
    </div>

    <div class="bottom-grid">
        <div class="table-card">
            <div class="table-card-header">
                <h3><i class="fas fa-history"></i> Recent Bookings</h3>
                <a href="my_bookings.php" style="color:#b7500a; font-size:12px; text-decoration:none; font-weight:bold;">View All →</a>
            </div>
            <?php if (mysqli_num_rows($recent) > 0): ?>
            <table>
                <thead>
                    <tr><th>Room</th><th>Date</th><th>Time</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($recent)): $cls = 'status-' . strtolower($row['status']); ?>
                    <tr>
                        <td><i class="fas fa-door-open" style="color:#b7500a; margin-right:6px;"></i><?= htmlspecialchars($row['room_name']) ?></td>
                        <td><?= date('d M Y', strtotime($row['booking_date'])) ?></td>
                        <td><?= $row['time_slot'] ?></td>
                        <td><span class="status-badge <?= $cls ?>"><?= $row['status'] ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state"><i class="fas fa-calendar-times"></i><p>No bookings yet.</p></div>
            <?php endif; ?>
        </div>

        <div class="quick-links-card">
            <div class="card-header"><h3><i class="fas fa-bolt"></i> Quick Actions</h3></div>
            <div class="quick-links-wrap">
                <a href="book_room.php" class="quick-link-btn">
                    <i class="fas fa-calendar-plus"></i>
                    <div><div>Book a Room</div><p>Reserve a room</p></div>
                </a>
                <a href="my_bookings.php" class="quick-link-btn">
                    <i class="fas fa-list-alt"></i>
                    <div><div>My Bookings</div><p>View your bookings</p></div>
                </a>
                <a href="book_equipment.php" class="quick-link-btn">
                    <i class="fas fa-tools"></i>
                    <div><div>Book Equipment</div><p>Request equipment</p></div>
                </a>
                <a href="my_equipment.php" class="quick-link-btn">
                    <i class="fas fa-box"></i>
                    <div><div>My Equipment</div><p>Track requests</p></div>
                </a>
                <a href="complaint.php" class="quick-link-btn">
                    <i class="fas fa-exclamation-circle"></i>
                    <div><div>Complaint</div><p>Submit a complaint</p></div>
                </a>
            </div>
        </div>
    </div>
</div>
</body>
</html>