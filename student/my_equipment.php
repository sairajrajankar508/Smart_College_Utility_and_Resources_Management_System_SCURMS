<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];


if (isset($_GET['id'])) {
    $eq_booking_id = (int)$_GET['id'];
    mysqli_query($conn, "DELETE FROM equipment_bookings 
                         WHERE eq_booking_id='$eq_booking_id' 
                         AND user_id='$user_id' 
                         AND status='Pending'");
    header("Location: my_equipment.php");
    exit();
}


$requests = mysqli_query($conn, "
    SELECT eb.eq_booking_id, e.equipment_name, eb.booking_date, eb.quantity, eb.status
    FROM equipment_bookings eb
    JOIN equipment e ON eb.equipment_id = e.equipment_id
    WHERE eb.user_id = '$user_id'
    ORDER BY eb.eq_booking_id DESC
");

$total    = mysqli_num_rows($requests);
$pending  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM equipment_bookings WHERE user_id='$user_id' AND status='Pending'"))[0];
$approved = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM equipment_bookings WHERE user_id='$user_id' AND status='Approved'"))[0];
$rejected = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM equipment_bookings WHERE user_id='$user_id' AND status='Rejected'"))[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Equipment - SCURMS</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f0f7f4;
            display: flex;
            min-height: 100vh;
        }

        .top-bar {
            height: 5px;
            background: #2d6a5f;
            width: 100%;
            position: fixed;
            top: 0; left: 0;
            z-index: 999;
        }

        
        .sidebar {
            width: 240px;
            background: #1e3a34;
            color: white;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            height: 100vh;
            z-index: 100;
        }

        .sidebar-logo {
            padding: 20px;
            background: #2d6a5f;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .sidebar-logo i { font-size: 20px; }
        .sidebar-logo-wrap { display: flex; flex-direction: column; }
        .sidebar-logo span { font-size: 11px; font-weight: normal; opacity: 0.75; margin-top: 2px; }

        .sidebar-menu { list-style: none; padding: 10px 0; flex: 1; overflow-y: auto; }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 20px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 14px;
            transition: 0.2s;
            border-left: 3px solid transparent;
        }

        .sidebar-menu li a:hover { background: rgba(255,255,255,0.08); color: white; }

        .sidebar-menu li a.active {
            background: rgba(45,106,95,0.3);
            color: white;
            border-left-color: #4db6a4;
            font-weight: bold;
        }

        .sidebar-menu li a i { width: 18px; text-align: center; }

        .sidebar-divider { padding: 10px 18px 4px; font-size: 10px; text-transform: uppercase; letter-spacing: 1.5px; color: rgba(255,255,255,0.35); font-weight: bold; }

        .sidebar-footer { padding: 16px 20px; border-top: 1px solid rgba(255,255,255,0.1); }
        .sidebar-footer a {
            color: rgba(255,255,255,0.55);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            transition: 0.2s;
        }
        .sidebar-footer a:hover { color: #fc8181; }

        
        .main-content { margin-left: 240px; padding: 30px; flex: 1; }

        .page-header {
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .page-header h2 { font-size: 22px; font-weight: bold; color: #2d3748; }
        .page-header p  { color: #718096; font-size: 13px; margin-top: 4px; }

        .btn-new {
            padding: 10px 18px;
            background: #2d6a5f;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.2s;
        }

        .btn-new:hover { background: #234e45; }

        
        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .card {
            background: white;
            border-radius: 8px;
            padding: 18px 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            display: flex;
            align-items: center;
            gap: 14px;
            border-left: 4px solid #2d6a5f;
        }

        .card-icon {
            width: 42px; height: 42px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 17px; flex-shrink: 0;
        }

        .icon-main   { background: #e6f7f4; color: #2d6a5f; }
        .icon-yellow { background: #fffbeb; color: #d69e2e; }
        .icon-green  { background: #f0fff4; color: #276749; }
        .icon-red    { background: #fff5f5; color: #c53030; }

        .card-info h3 { font-size: 22px; font-weight: bold; color: #2d3748; }
        .card-info p  { font-size: 12px; color: #718096; margin-top: 2px; }

        
        .table-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            overflow: hidden;
        }

        .table-card-header {
            padding: 14px 20px;
            border-bottom: 2px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f7fafc;
        }

        .table-card-header h3 { font-size: 15px; color: #2d3748; font-weight: bold; }

        .count-badge {
            background: #e6f7f4;
            color: #2d6a5f;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        
        table { width: 100%; border-collapse: collapse; }

        thead th {
            padding: 12px 18px;
            text-align: left;
            background: #f7fafc;
            color: #4a5568;
            font-weight: bold;
            font-size: 13px;
            border-bottom: 2px solid #e2e8f0;
        }

        tbody td {
            padding: 13px 18px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
            color: #2d3748;
        }

        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #f7fafc; }

        
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }

        .status-pending  { background: #fffbeb; color: #d69e2e; }
        .status-approved { background: #f0fff4; color: #276749; }
        .status-rejected { background: #fff5f5; color: #c53030; }

        
        a.cancel-btn {
            padding: 4px 10px;
            background: #fc8181;
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: 0.2s;
            margin-left: 8px;
            vertical-align: middle;
        }

        a.cancel-btn:hover { background: #e53e3e; }

        
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: #a0aec0;
        }

        .empty-state i { font-size: 40px; margin-bottom: 12px; display: block; color: #e2e8f0; }
        .empty-state p { font-size: 14px; margin-bottom: 16px; }

        .empty-state a {
            display: inline-block;
            padding: 10px 20px;
            background: #2d6a5f;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }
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
        <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <div class="sidebar-divider">Rooms</div>
        <li><a href="book_room.php"><i class="fas fa-calendar-plus"></i> Book Room</a></li>
        <li><a href="my_bookings.php"><i class="fas fa-list-alt"></i> My Bookings</a></li>
        <div class="sidebar-divider">Equipment</div>
        <li><a href="book_equipment.php"><i class="fas fa-tools"></i> Book Equipment</a></li>
        <li><a href="my_equipment.php" class="active"><i class="fas fa-box"></i> My Equipment</a></li>
        <div class="sidebar-divider">Utility</div>
        <li><a href="complaint.php"><i class="fas fa-exclamation-circle"></i> Complaint</a></li>
    </ul>
    <div class="sidebar-footer">
        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>


<div class="main-content">

    
    <div class="page-header">
        <div>
            <h2>My Equipment</h2>
            <p>Track all your equipment booking requests</p>
        </div>
        <a href="book_equipment.php" class="btn-new">
            <i class="fas fa-plus"></i> New Request
        </a>
    </div>

    
    <div class="cards">
        <div class="card">
            <div class="card-icon icon-main"><i class="fas fa-box"></i></div>
            <div class="card-info"><h3><?= $total ?></h3><p>Total</p></div>
        </div>
        <div class="card">
            <div class="card-icon icon-yellow"><i class="fas fa-clock"></i></div>
            <div class="card-info"><h3><?= $pending ?></h3><p>Pending</p></div>
        </div>
        <div class="card">
            <div class="card-icon icon-green"><i class="fas fa-check-circle"></i></div>
            <div class="card-info"><h3><?= $approved ?></h3><p>Approved</p></div>
        </div>
        <div class="card">
            <div class="card-icon icon-red"><i class="fas fa-times-circle"></i></div>
            <div class="card-info"><h3><?= $rejected ?></h3><p>Rejected</p></div>
        </div>
    </div>

    
    <div class="table-card">
        <div class="table-card-header">
            <h3><i class="fas fa-box"></i> Equipment Request History</h3>
            <span class="count-badge"><?= $total ?> Records</span>
        </div>

        <?php if ($total > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Equipment Name</th>
                    <th>Booking Date</th>
                    <th>Quantity</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                mysqli_data_seek($requests, 0);
                while ($row = mysqli_fetch_assoc($requests)):
                    $cls = 'status-' . strtolower($row['status']);
                ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td>
                        <i class="fas fa-tools" style="color:#2d6a5f; margin-right:6px;"></i>
                        <?= htmlspecialchars($row['equipment_name']) ?>
                    </td>
                    <td><?= date('d M Y', strtotime($row['booking_date'])) ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td>
                        <span class="status-badge <?= $cls ?>"><?= $row['status'] ?></span>
                        <?php if ($row['status'] == 'Pending'): ?>
                            <a class="cancel-btn"
                               href="?id=<?= $row['eq_booking_id'] ?>"
                               onclick="return confirm('Cancel this equipment request?')">
                               <i class="fas fa-times"></i> Cancel
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-box-open"></i>
            <p>You have no equipment requests yet.</p>
            
        </div>
        <?php endif; ?>

    </div>

</div>

</body>
</html>