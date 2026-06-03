<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCURMS - Smart College Utility & Resources Management System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f0f4f8;
            color: #2d3748;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        
        nav {
            background: #1e3a5f;
            padding: 0 40px;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-size: 18px;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-logo i { color: #f6ad55; font-size: 20px; }
        .nav-logo span { color: #f6ad55; }

        .nav-buttons { display: flex; gap: 10px; }

        .btn-login {
            padding: 8px 20px;
            background: transparent;
            color: white;
            border: 1.5px solid rgba(255,255,255,0.45);
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-family: Arial, sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: 0.2s;
        }
        .btn-login:hover { background: rgba(255,255,255,0.1); border-color: white; }

        .btn-register {
            padding: 8px 20px;
            background: #f6ad55;
            color: #1e3a5f;
            border: 1.5px solid #f6ad55;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            font-family: Arial, sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: 0.2s;
        }
        .btn-register:hover { background: #ed8936; border-color: #ed8936; }

        
        .hero {
            background: linear-gradient(135deg, #1e3a5f 0%, #2a4f7c 100%);
            color: white;
            text-align: center;
            padding: 64px 24px 56px;
        }

        .hero-icon {
            width: 70px;
            height: 70px;
            background: rgba(246,173,85,0.18);
            border: 2px solid rgba(246,173,85,0.45);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: #f6ad55;
            margin: 0 auto 20px;
        }

        .hero-label {
            font-size: 12px;
            color: rgba(255,255,255,0.5);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 12px;
        }

        .hero h1 {
            font-size: 34px;
            font-weight: bold;
            margin-bottom: 14px;
            line-height: 1.2;
        }

        .hero h1 span { color: #f6ad55; }

        .hero p {
            font-size: 15px;
            color: rgba(255,255,255,0.7);
            max-width: 480px;
            margin: 0 auto 34px;
            line-height: 1.7;
        }

        .hero-btns {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-hero-login {
            padding: 12px 32px;
            background: white;
            color: #1e3a5f;
            border-radius: 8px;
            text-decoration: none;
            font-size: 15px;
            font-weight: bold;
            font-family: Arial, sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.2s;
        }
        .btn-hero-login:hover { background: #edf2f7; transform: translateY(-1px); }

        .btn-hero-register {
            padding: 12px 32px;
            background: #f6ad55;
            color: #1e3a5f;
            border-radius: 8px;
            text-decoration: none;
            font-size: 15px;
            font-weight: bold;
            font-family: Arial, sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.2s;
        }
        .btn-hero-register:hover { background: #ed8936; transform: translateY(-1px); }

        
        .stats-bar {
            background: white;
            border-bottom: 1px solid #e2e8f0;
            padding: 20px 40px;
            display: flex;
            justify-content: center;
            gap: 56px;
            flex-wrap: wrap;
        }

        .stat { text-align: center; }
        .stat h3 { font-size: 22px; font-weight: bold; color: #1e3a5f; }
        .stat p  { font-size: 12px; color: #718096; margin-top: 2px; text-transform: uppercase; letter-spacing: 0.5px; }

        
        .main-section {
            max-width: 980px;
            margin: 0 auto;
            padding: 48px 24px;
            flex: 1;
            width: 100%;
        }

        .sec-heading {
            text-align: center;
            margin-bottom: 30px;
        }
        .sec-heading h2 { font-size: 20px; font-weight: bold; color: #1e3a5f; margin-bottom: 6px; }
        .sec-heading p  { font-size: 13px; color: #718096; }

        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 44px;
        }

        .feature-card {
            background: white;
            border-radius: 10px;
            padding: 22px 18px;
            box-shadow: 0 1px 6px rgba(0,0,0,0.07);
            border-left: 4px solid #1e3a5f;
            transition: 0.2s;
        }
        .feature-card:hover { transform: translateY(-2px); box-shadow: 0 4px 14px rgba(0,0,0,0.1); }

        .feat-icon {
            width: 40px; height: 40px;
            background: #ebf4ff;
            color: #1e3a5f;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            margin-bottom: 12px;
        }

        .feature-card h4 { font-size: 14px; font-weight: bold; color: #2d3748; margin-bottom: 6px; }
        .feature-card p  { font-size: 13px; color: #718096; line-height: 1.6; }

        
        .roles-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .role-card {
            background: white;
            border-radius: 10px;
            padding: 26px 18px;
            text-align: center;
            box-shadow: 0 1px 6px rgba(0,0,0,0.07);
            transition: 0.2s;
        }
        .role-card:hover { transform: translateY(-2px); box-shadow: 0 4px 14px rgba(0,0,0,0.1); }

        .role-card.admin   { border-top: 4px solid #5a67d8; }
        .role-card.faculty { border-top: 4px solid #ed8936; }
        .role-card.student { border-top: 4px solid #38b2ac; }

        .role-icon {
            width: 50px; height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin: 0 auto 12px;
        }

        .ri-admin   { background: #ebf4ff; color: #5a67d8; }
        .ri-faculty { background: #fffaf0; color: #ed8936; }
        .ri-student { background: #e6fffa; color: #38b2ac; }

        .role-card h4 { font-size: 15px; font-weight: bold; color: #2d3748; margin-bottom: 6px; }
        .role-card p  { font-size: 13px; color: #718096; line-height: 1.6; }

        
        footer {
            background: #1e3a5f;
            color: rgba(255,255,255,0.55);
            text-align: center;
            padding: 16px 24px;
            font-size: 13px;
        }
        footer span { color: #f6ad55; }
    </style>
</head>
<body>


<nav>
    <a href="index.php" class="nav-logo">
        <i class="fas fa-university"></i>
        SCURMS
    </a>
    <div class="nav-buttons">
        <a href="auth/login.php" class="btn-login">
            <i class="fas fa-sign-in-alt"></i> Login
        </a>
        <a href="auth/register.php" class="btn-register">
            <i class="fas fa-user-plus"></i> Register
        </a>
    </div>
</nav>


<div class="hero">
    <div class="hero-icon"><i class="fas fa-university"></i></div>
    <p class="hero-label">Smart College Utility &amp; Resources Management System</p>
    <h1>Welcome to <span>SCURMS</span></h1>
    <p>A complete system for booking rooms, managing equipment, and handling complaints — for Admin, Faculty &amp; Students.</p>
    <div class="hero-btns">
        <a href="auth/login.php" class="btn-hero-login">
            <i class="fas fa-sign-in-alt"></i> Login
        </a>
        <a href="auth/register.php" class="btn-hero-register">
            <i class="fas fa-user-plus"></i> Register
        </a>
    </div>
</div>


<div class="stats-bar">
    <div class="stat"><h3>3</h3><p>User Roles</p></div>
    <div class="stat"><h3>6+</h3><p>Features</p></div>
    <div class="stat"><h3>100%</h3><p>Web Based</p></div>
    <div class="stat"><h3>24/7</h3><p>Access</p></div>
</div>


<div class="main-section">

    
    <div class="sec-heading">
        <h2>Key Features</h2>
        <p>Everything you need to manage college resources in one place</p>
    </div>

    <div class="features-grid">
        <div class="feature-card">
            <div class="feat-icon"><i class="fas fa-door-open"></i></div>
            <h4>Room Booking</h4>
            <p>Book classrooms and labs. Admin approves or rejects requests with full tracking.</p>
        </div>
        <div class="feature-card">
            <div class="feat-icon"><i class="fas fa-tools"></i></div>
            <h4>Equipment Requests</h4>
            <p>Request projectors, laptops and more. Track quantity and approval status easily.</p>
        </div>
        <div class="feature-card">
            <div class="feat-icon"><i class="fas fa-exclamation-circle"></i></div>
            <h4>Complaint System</h4>
            <p>Submit complaints with priority levels. Admin reviews and marks them as resolved.</p>
        </div>
        <div class="feature-card">
            <div class="feat-icon"><i class="fas fa-users"></i></div>
            <h4>User Management</h4>
            <p>Admin manages all faculty and student accounts with role-based access control.</p>
        </div>
        <div class="feature-card">
            <div class="feat-icon"><i class="fas fa-chart-bar"></i></div>
            <h4>Reports</h4>
            <p>View booking, equipment, and complaint statistics from the admin dashboard.</p>
        </div>
        <div class="feature-card">
            <div class="feat-icon"><i class="fas fa-user-shield"></i></div>
            <h4>Role-Based Access</h4>
            <p>Three separate panels — Admin, Faculty, Student — each with their own permissions.</p>
        </div>
    </div>

    
    <div class="sec-heading">
        <h2>Who Uses SCURMS?</h2>
        <p>Three dedicated panels for each user type in your college</p>
    </div>

    <div class="roles-grid">
        <div class="role-card admin">
            <div class="role-icon ri-admin"><i class="fas fa-user-shield"></i></div>
            <h4>Admin</h4>
            <p>Manages everything — users, rooms, equipment, complaints, faculty, and reports.</p>
        </div>
        <div class="role-card faculty">
            <div class="role-icon ri-faculty"><i class="fas fa-chalkboard-teacher"></i></div>
            <h4>Faculty</h4>
            <p>Books rooms and equipment, tracks requests, and submits complaints easily.</p>
        </div>
        <div class="role-card student">
            <div class="role-icon ri-student"><i class="fas fa-graduation-cap"></i></div>
            <h4>Student</h4>
            <p>Reserves rooms, requests equipment, and raises complaints from their panel.</p>
        </div>
    </div>

</div>



</body>
</html>