<?php
session_start();

if (!isset($_SESSION["admin_logged_in"]) ||
    $_SESSION["admin_logged_in"] !== true) {

    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>

    <title>Student Management System</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        .navbar {
            background: #1f2937;
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            margin: 0;
        }

        .login-btn {
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 6px;
        }

        .hero {
            text-align: center;
            padding: 80px 20px;
        }

        .hero h1 {
            font-size: 42px;
            color: #1f2937;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 18px;
            color: #666;
        }

        .buttons {
            margin-top: 30px;
        }

        .button {
            display: inline-block;
            padding: 13px 25px;
            margin: 8px;
            border-radius: 7px;
            text-decoration: none;
            color: white;
            background: #2563eb;
        }

        .button.secondary {
            background: #374151;
        }

        .features {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            padding: 20px;
        }

        .card {
            background: white;
            width: 250px;
            padding: 25px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .card h3 {
            color: #2563eb;
        }

        footer {
            margin-top: 50px;
            background: #1f2937;
            color: white;
            text-align: center;
            padding: 20px;
        }

    </style>

</head>

<body>


<div class="navbar">

    <h2>Student Management System</h2>

    <a href="login.php" class="login-btn">
        Admin Login
    </a>

</div>


<div class="hero">

    <h1>Welcome to Student Management System</h1>

    <p>
        Manage student information easily and efficiently.
    </p>


    <div class="buttons">

        <a href="login.php" class="button">
            Admin Login
        </a>

        <a href="view_students.php" class="button secondary">
            View Students
        </a>

    </div>

</div>


<div class="features">


    <div class="card">

        <h3>👨‍🎓 Students</h3>

        <p>
            Add and manage student information.
        </p>

    </div>


    <div class="card">

        <h3>📷 Photos</h3>

        <p>
            Store and display student photos.
        </p>

    </div>


    <div class="card">

        <h3>📊 Dashboard</h3>

        <p>
            Manage everything from one dashboard.
        </p>

    </div>


</div>


<footer>

    <p>
        Student Management System
    </p>

</footer>


</body>

</html>