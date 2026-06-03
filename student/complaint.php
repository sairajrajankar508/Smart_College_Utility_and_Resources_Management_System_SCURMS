<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = "";
$error   = "";

if (isset($_POST['submit'])) {
    $complaint_type = mysqli_real_escape_string($conn, $_POST['complaint_type']);
    $description    = mysqli_real_escape_string($conn, $_POST['description']);
    $priority       = mysqli_real_escape_string($conn, $_POST['priority']);

    if (empty($description)) {
        $error = "Please enter a description.";
    } else {
        $query = "INSERT INTO complaints (user_id, complaint_type, description, priority, status)
                  VALUES ('$user_id', '$complaint_type', '$description', '$priority', 'Open')";
        if (mysqli_query($conn, $query)) {
            $success = "Complaint submitted successfully!";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}


$complaints = mysqli_query($conn, "
    SELECT * FROM complaints 
    WHERE user_id = '$user_id' 
    ORDER BY complaint_id DESC
");

$total    = mysqli_num_rows($complaints);
$open     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM complaints WHERE user_id='$user_id' AND status='Open'"))[0];
$resolved = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM complaints WHERE user_id='$user_id' AND status='Resolved'"))[0];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Complaint - SCURMS</title>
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

        .page-header { margin-bottom: 24px; }
        .page-header h2 { font-size: 22px; font-weight: bold; color: #2d3748; }
        .page-header p  { color: #718096; font-size: 13px; margin-top: 4px; }

        
        .layout { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; align-items: start; }

        
        .form-card {
            background: white;
            border-radius: 8px;
            padding: 24px 26px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        }

        .form-card h3 {
            font-size: 15px;
            font-weight: bold;
            color: #2d3748;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        .form-card h3 i { color: #2d6a5f; margin-right: 8px; }

        
        .success-msg {
            background: #f0fff4;
            border-left: 3px solid #68d391;
            color: #276749;
            padding: 10px 14px;
            border-radius: 4px;
            font-size: 13px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .error-msg {
            background: #fff5f5;
            border-left: 3px solid #fc8181;
            color: #c53030;
            padding: 10px 14px;
            border-radius: 4px;
            font-size: 13px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        
        .form-group { margin-bottom: 16px; }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #4a5568;
            margin-bottom: 6px;
        }

        .form-group label i { color: #2d6a5f; margin-right: 6px; }

        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            color: #2d3748;
            background: white;
            font-family: Arial, sans-serif;
            transition: 0.2s;
        }

        .form-group textarea { resize: vertical; min-height: 110px; }

        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #2d6a5f;
            box-shadow: 0 0 0 3px rgba(45,106,95,0.1);
        }

        .divider { border: none; border-top: 1px solid #e2e8f0; margin: 18px 0; }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background: #2d6a5f;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-family: Arial, sans-serif;
        }

        .btn-submit:hover { background: #234e45; }

        
        .history-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            overflow: hidden;
        }

        
        .mini-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 24px;
        }

        .mini-card {
            background: white;
            border-radius: 8px;
            padding: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 4px solid #2d6a5f;
        }

        .mini-icon {
            width: 38px; height: 38px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; flex-shrink: 0;
        }

        .icon-main   { background: #e6f7f4; color: #2d6a5f; }
        .icon-yellow { background: #fffbeb; color: #d69e2e; }
        .icon-green  { background: #f0fff4; color: #276749; }

        .mini-info h3 { font-size: 20px; font-weight: bold; color: #2d3748; }
        .mini-info p  { font-size: 11px; color: #718096; margin-top: 1px; }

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
            padding: 11px 16px;
            text-align: left;
            background: #f7fafc;
            color: #4a5568;
            font-weight: bold;
            font-size: 12px;
            border-bottom: 2px solid #e2e8f0;
        }

        tbody td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
            color: #2d3748;
        }

        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #f7fafc; }

        
        .status-badge {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            display: inline-block;
        }

        .status-open     { background: #fffbeb; color: #d69e2e; }
        .status-resolved { background: #f0fff4; color: #276749; }
        .status-rejected { background: #fff5f5; color: #c53030; }

        .priority-badge {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            display: inline-block;
        }

        .priority-high   { background: #fff5f5; color: #c53030; }
        .priority-medium { background: #fffbeb; color: #d69e2e; }
        .priority-low    { background: #f0fff4; color: #276749; }

        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #a0aec0;
        }

        .empty-state i { font-size: 36px; margin-bottom: 10px; display: block; color: #e2e8f0; }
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
        <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <div class="sidebar-divider">Rooms</div>
        <li><a href="book_room.php"><i class="fas fa-calendar-plus"></i> Book Room</a></li>
        <li><a href="my_bookings.php"><i class="fas fa-list-alt"></i> My Bookings</a></li>
        <div class="sidebar-divider">Equipment</div>
        <li><a href="book_equipment.php"><i class="fas fa-tools"></i> Book Equipment</a></li>
        <li><a href="my_equipment.php"><i class="fas fa-box"></i> My Equipment</a></li>
        <div class="sidebar-divider">Utility</div>
        <li><a href="complaint.php" class="active"><i class="fas fa-exclamation-circle"></i> Complaint</a></li>
    </ul>
    <div class="sidebar-footer">
        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>


<div class="main-content">

    <div class="page-header">
        <h2>Complaints</h2>
        <p>Submit a complaint and track its status</p>
    </div>

    
    <div class="mini-cards">
        <div class="mini-card">
            <div class="mini-icon icon-main"><i class="fas fa-list"></i></div>
            <div class="mini-info"><h3><?= $total ?></h3><p>Total</p></div>
        </div>
        <div class="mini-card">
            <div class="mini-icon icon-yellow"><i class="fas fa-clock"></i></div>
            <div class="mini-info"><h3><?= $open ?></h3><p>Open</p></div>
        </div>
        <div class="mini-card">
            <div class="mini-icon icon-green"><i class="fas fa-check-circle"></i></div>
            <div class="mini-info"><h3><?= $resolved ?></h3><p>Resolved</p></div>
        </div>
    </div>

    
    <div class="layout">

        
        <div class="form-card">
            <h3><i class="fas fa-paper-plane"></i> Submit New Complaint</h3>

            <?php if ($success != ""): ?>
                <div class="success-msg"><i class="fas fa-check-circle"></i> <?= $success ?></div>
            <?php endif; ?>

            <?php if ($error != ""): ?>
                <div class="error-msg"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
            <?php endif; ?>

            <form method="POST">

                <div class="form-group">
                    <label><i class="fas fa-tag"></i> Complaint Type</label>
                    <select name="complaint_type" required>
                        <option value="">-- Select Type --</option>
                        <option value="Electrical">Electrical</option>
                        <option value="Plumbing">Plumbing</option>
                        <option value="Equipment Damage">Equipment Damage</option>
                        <option value="Internet/Network">Internet / Network</option>
                        <option value="Cleanliness">Cleanliness</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-flag"></i> Priority</label>
                    <select name="priority" required>
                        <option value="">-- Select Priority --</option>
                        <option value="High">High</option>
                        <option value="Medium">Medium</option>
                        <option value="Low">Low</option>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-align-left"></i> Description</label>
                    <textarea name="description" placeholder="Describe your complaint in detail..." required></textarea>
                </div>

                <hr class="divider">

                <button type="submit" name="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Submit Complaint
                </button>

            </form>
        </div>

        
        <div class="history-card">
            <div class="table-card-header">
                <h3><i class="fas fa-history"></i> My Complaint History</h3>
                <span class="count-badge"><?= $total ?> Records</span>
            </div>

            <?php if ($total > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Type</th>
                        <th>Priority</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 1;
                    mysqli_data_seek($complaints, 0);
                    while ($row = mysqli_fetch_assoc($complaints)):
                        $s_cls = 'status-'   . strtolower($row['status']);
                        $p_cls = 'priority-' . strtolower($row['priority']);
                    ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($row['complaint_type']) ?></td>
                        <td><span class="priority-badge <?= $p_cls ?>"><?= $row['priority'] ?></span></td>
                        <td><span class="status-badge <?= $s_cls ?>"><?= $row['status'] ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-check-double"></i>
                <p>No complaints submitted yet.</p>
            </div>
            <?php endif; ?>

        </div>

    </div>

</div>

</body>
</html>