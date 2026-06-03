<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../auth/login.php");
    exit;
}

include("../config/db.php");

$user_id = $_SESSION['user_id'];
$name    = $_SESSION['name'];

$total    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM bookings WHERE user_id='$user_id'"))['c'];
$pending  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM bookings WHERE user_id='$user_id' AND status='Pending'"))['c'];
$approved = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM bookings WHERE user_id='$user_id' AND status='Approved'"))['c'];
$rejected = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM bookings WHERE user_id='$user_id' AND status='Rejected'"))['c'];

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
    <title>Student Dashboard - SCURMS</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f7f4; display: flex; min-height: 100vh; }

        .top-bar { height: 5px; background: #2d6a5f; width: 100%; position: fixed; top: 0; left: 0; z-index: 999; }

        .sidebar { width: 240px; background: #1e3a34; color: white; display: flex; flex-direction: column; position: fixed; top: 0; left: 0; height: 100vh; z-index: 100; }
        .sidebar-logo { padding: 20px; background: #2d6a5f; display: flex; align-items: center; gap: 10px; font-size: 18px; font-weight: bold; letter-spacing: 1px; }
        .sidebar-logo i { font-size: 20px; }
        .sidebar-logo-wrap { display: flex; flex-direction: column; }
        .sidebar-logo span { font-size: 11px; font-weight: normal; opacity: 0.75; margin-top: 2px; }
        .sidebar-divider { padding: 10px 18px 4px; font-size: 10px; text-transform: uppercase; letter-spacing: 1.5px; color: rgba(255,255,255,0.35); font-weight: bold; }
        .sidebar-menu { list-style: none; padding: 10px 0; flex: 1; overflow-y: auto; }
        .sidebar-menu li a { display: flex; align-items: center; gap: 12px; padding: 11px 20px; color: rgba(255,255,255,0.7); text-decoration: none; font-size: 14px; transition: 0.2s; border-left: 3px solid transparent; }
        .sidebar-menu li a:hover { background: rgba(255,255,255,0.08); color: white; }
        .sidebar-menu li a.active { background: rgba(45,106,95,0.3); color: white; border-left-color: #4db6a4; font-weight: bold; }
        .sidebar-menu li a i { width: 18px; text-align: center; }
        .sidebar-footer { padding: 16px 20px; border-top: 1px solid rgba(255,255,255,0.1); display: flex; flex-direction: column; gap: 4px; }
        .sidebar-footer a { color: rgba(255,255,255,0.55); text-decoration: none; display: flex; align-items: center; gap: 10px; font-size: 13px; transition: 0.2s; }
        .sidebar-footer a:hover { color: #fc8181; }

        .main-content { margin-left: 240px; padding: 30px; flex: 1; }
        .page-header { margin-bottom: 24px; }
        .page-header h2 { font-size: 22px; font-weight: bold; color: #2d3748; }
        .page-header p { color: #718096; font-size: 13px; margin-top: 4px; }

        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 26px; }
        .card { background: white; border-radius: 8px; padding: 20px 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); display: flex; align-items: center; gap: 14px; border-left: 4px solid #2d6a5f; transition: 0.2s; }
        .card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .card-icon { width: 46px; height: 46px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
        .icon-main   { background: #e6f7f4; color: #2d6a5f; }
        .icon-yellow { background: #fffbeb; color: #d69e2e; }
        .icon-green  { background: #f0fff4; color: #276749; }
        .icon-red    { background: #fff5f5; color: #c53030; }
        .icon-teal   { background: #e6fffa; color: #2c7a7b; }
        .card-info h3 { font-size: 24px; font-weight: bold; color: #2d3748; }
        .card-info p  { font-size: 12px; color: #718096; margin-top: 2px; }

        .bottom-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; }

        .table-card { background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); overflow: hidden; margin-bottom: 24px; }
        .table-card-header { padding: 14px 20px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; background: #f7fafc; }
        .table-card-header h3 { font-size: 15px; color: #2d3748; font-weight: bold; }

        .card-header { padding: 14px 18px; border-bottom: 1px solid #e2e8f0; background: #f7fafc; }
        .card-header h3 { font-size: 14px; color: #2d3748; font-weight: bold; }

        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 18px; text-align: left; border-bottom: 1px solid #e2e8f0; font-size: 14px; }
        th { background: #f7fafc; color: #4a5568; font-weight: bold; font-size: 13px; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f7fafc; }
        td { color: #2d3748; }

        .status-badge { padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; display: inline-block; }
        .status-pending  { background: #fffbeb; color: #d69e2e; }
        .status-approved { background: #f0fff4; color: #276749; }
        .status-rejected { background: #fff5f5; color: #c53030; }

        .quick-card-wrap { background: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); overflow: hidden; }
        .quick-links-wrap { padding: 14px; display: flex; flex-direction: column; gap: 8px; }
        .quick-link-btn { display: flex; align-items: center; gap: 12px; padding: 11px 14px; background: #f7fafc; border-radius: 6px; text-decoration: none; color: #2d3748; font-size: 13px; font-weight: bold; border-left: 3px solid #2d6a5f; transition: 0.2s; }
        .quick-link-btn:hover { background: #e6f7f4; transform: translateX(3px); }
        .quick-link-btn i { font-size: 15px; color: #2d6a5f; width: 18px; text-align: center; }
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
        <i class="fas fa-graduation-cap"></i>
        <div class="sidebar-logo-wrap">SCURMS <span>Student Panel</span></div>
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
    <div class="page-header" style="display:flex; align-items:center; justify-content:space-between; margin-bottom:24px;">
        <div>
            <h2>Welcome, <?= htmlspecialchars($name) ?></h2>
            <p>Here's a summary of your booking activity</p>
        </div>
        <a href="../auth/profile.php" style="display:inline-flex; align-items:center; gap:8px; padding:10px 18px; background:white; color:#2d6a5f; border:2px solid #2d6a5f; border-radius:8px; text-decoration:none; font-size:13px; font-weight:bold; transition:0.2s; box-shadow:0 2px 6px rgba(0,0,0,0.06);" onmouseover="this.style.background='#2d6a5f';this.style.color='white'" onmouseout="this.style.background='white';this.style.color='#2d6a5f'">
            <i class="fas fa-user-circle" style="font-size:16px;"></i> My Profile
        </a>
    </div>

    <div class="cards">
        <div class="card"><div class="card-icon icon-teal"><i class="fas fa-calendar-alt"></i></div><div class="card-info"><h3><?= $total ?></h3><p>Total Bookings</p></div></div>
        <div class="card"><div class="card-icon icon-yellow"><i class="fas fa-clock"></i></div><div class="card-info"><h3><?= $pending ?></h3><p>Pending</p></div></div>
        <div class="card"><div class="card-icon icon-green"><i class="fas fa-check-circle"></i></div><div class="card-info"><h3><?= $approved ?></h3><p>Approved</p></div></div>
        <div class="card"><div class="card-icon icon-red"><i class="fas fa-times-circle"></i></div><div class="card-info"><h3><?= $rejected ?></h3><p>Rejected</p></div></div>
    </div>

    <div class="bottom-grid">

        <div class="table-card">
            <div class="table-card-header">
                <h3><i class="fas fa-history"></i> Recent Bookings</h3>
                <a href="my_bookings.php" style="color:#2d6a5f; font-size:12px; text-decoration:none; font-weight:bold;">View All →</a>
            </div>
            <table>
                <thead>
                    <tr><th>Room</th><th>Date</th><th>Time Slot</th><th>Status</th></tr>
                </thead>
                <tbody>
                <?php if (mysqli_num_rows($recent) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($recent)):
                        $cls = 'status-' . strtolower($row['status']); ?>
                        <tr>
                            <td><i class="fas fa-door-open" style="color:#2d6a5f; margin-right:6px;"></i><?= htmlspecialchars($row['room_name']) ?></td>
                            <td><?= date('d M Y', strtotime($row['booking_date'])) ?></td>
                            <td><?= $row['time_slot'] ?></td>
                            <td><span class="status-badge <?= $cls ?>"><?= $row['status'] ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4"><div class="empty-state"><i class="fas fa-calendar-times"></i><p>No bookings yet</p></div></td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="quick-card-wrap">
            <div class="card-header"><h3><i class="fas fa-bolt"></i> Quick Actions</h3></div>
            <div class="quick-links-wrap">
                <a href="book_room.php" class="quick-link-btn">
                    <i class="fas fa-calendar-plus"></i>
                    <div>Book a Room<p>New booking request</p></div>
                </a>
                <a href="my_bookings.php" class="quick-link-btn">
                    <i class="fas fa-list-alt"></i>
                    <div>My Bookings<p>Track booking status</p></div>
                </a>
                <a href="book_equipment.php" class="quick-link-btn">
                    <i class="fas fa-tools"></i>
                    <div>Book Equipment<p>Request equipment</p></div>
                </a>
                <a href="my_equipment.php" class="quick-link-btn">
                    <i class="fas fa-box"></i>
                    <div>My Equipment<p>Track requests</p></div>
                </a>
                <a href="complaint.php" class="quick-link-btn">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>Complaint<p>Report an issue</p></div>
                </a>
            </div>
        </div>

    </div>
</div>

</body>
</html>