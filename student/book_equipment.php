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

$equipment = mysqli_query($conn, "SELECT * FROM equipment WHERE quantity > 0");

if (isset($_POST['book'])) {
    $equipment_id = (int)$_POST['equipment_id'];
    $booking_date = $_POST['booking_date'];
    $quantity     = (int)$_POST['quantity'];

    $eq = mysqli_fetch_assoc(mysqli_query($conn, "SELECT quantity FROM equipment WHERE equipment_id='$equipment_id'"));

    if ($quantity <= 0) {
        $error = "Please enter a valid quantity.";
    } elseif ($quantity > $eq['quantity']) {
        $error = "Requested quantity exceeds available stock!";
    } else {
        $insert = "INSERT INTO equipment_bookings (user_id, equipment_id, booking_date, quantity, status)
                   VALUES ('$user_id', '$equipment_id', '$booking_date', '$quantity', 'Pending')";
        if (mysqli_query($conn, $insert)) {
            $success = "Equipment request submitted! Waiting for admin approval.";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Equipment - SCURMS</title>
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

        
        .booking-card {
            background: white;
            border-radius: 8px;
            padding: 28px 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            max-width: 500px;
        }

        
        .success-msg {
            background: #f0fff4;
            border-left: 3px solid #68d391;
            color: #276749;
            padding: 10px 14px;
            border-radius: 4px;
            font-size: 13px;
            margin-bottom: 18px;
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
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        
        .form-group { margin-bottom: 18px; }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #4a5568;
            margin-bottom: 6px;
        }

        .form-group label i { color: #2d6a5f; margin-right: 6px; }

        .form-group select,
        .form-group input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            color: #2d3748;
            background: white;
            font-family: Arial, sans-serif;
            transition: 0.2s;
        }

        .form-group select:focus,
        .form-group input:focus {
            border-color: #2d6a5f;
            box-shadow: 0 0 0 3px rgba(45,106,95,0.1);
        }

        .divider { border: none; border-top: 1px solid #e2e8f0; margin: 20px 0; }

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

        .info-note {
            margin-top: 14px;
            font-size: 12px;
            color: #a0aec0;
            text-align: center;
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
        <li><a href="book_equipment.php" class="active"><i class="fas fa-tools"></i> Book Equipment</a></li>
        <li><a href="my_equipment.php"><i class="fas fa-box"></i> My Equipment</a></li>
        <div class="sidebar-divider">Utility</div>
        <li><a href="complaint.php"><i class="fas fa-exclamation-circle"></i> Complaint</a></li>
    </ul>
    <div class="sidebar-footer">
        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</div>


<div class="main-content">

    <div class="page-header">
        <h2>Book Equipment</h2>
        <p>Request equipment — subject to admin approval</p>
    </div>

    <div class="booking-card">

        <?php if ($success != ""): ?>
            <div class="success-msg">
                <i class="fas fa-check-circle"></i> <?= $success ?>
            </div>
        <?php endif; ?>

        <?php if ($error != ""): ?>
            <div class="error-msg">
                <i class="fas fa-exclamation-circle"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label><i class="fas fa-tools"></i> Select Equipment</label>
                <select name="equipment_id" required>
                    <option value="">-- Select Equipment --</option>
                    <?php
                    mysqli_data_seek($equipment, 0);
                    while ($eq = mysqli_fetch_assoc($equipment)):
                    ?>
                        <option value="<?= $eq['equipment_id'] ?>">
                            <?= htmlspecialchars($eq['equipment_name']) ?> (Available: <?= $eq['quantity'] ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label><i class="fas fa-calendar-alt"></i> Booking Date</label>
                <input type="date" name="booking_date" min="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-sort-numeric-up"></i> Quantity</label>
                <input type="number" name="quantity" min="1" placeholder="Enter quantity needed" required>
            </div>

            <hr class="divider">

            <button type="submit" name="book" class="btn-submit">
                <i class="fas fa-paper-plane"></i> Submit Request
            </button>

        </form>

        <p class="info-note">
            <i class="fas fa-info-circle"></i>
            Your request will be reviewed by the admin before approval.
        </p>

    </div>

</div>

</body>
</html>