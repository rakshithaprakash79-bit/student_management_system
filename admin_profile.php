<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION["admin_logged_in"]) ||
    $_SESSION["admin_logged_in"] !== true) {

    header("Location: http://localhost/Student%20Management%20System/login.php");
    exit();
}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0"
>

<title>Admin Profile</title>


<style>

* {
    box-sizing: border-box;
}

body {

    margin: 0;

    font-family: Arial, sans-serif;

    background: #f3f6fb;

    color: #1f2937;
}


/* Header */

.header {

    background: #111827;

    color: white;

    padding: 18px 30px;

    display: flex;

    justify-content: space-between;

    align-items: center;
}

.header h1 {

    margin: 0;

    font-size: 22px;
}

.logout {

    background: #dc2626;

    color: white;

    text-decoration: none;

    padding: 10px 18px;

    border-radius: 6px;
}


/* Container */

.container {

    width: 95%;

    max-width: 650px;

    margin: 40px auto;
}


/* Profile */

.profile-card {

    background: white;

    padding: 35px;

    border-radius: 15px;

    box-shadow:
        0 5px 20px rgba(0,0,0,0.08);

    text-align: center;
}


/* Admin Icon */

.admin-icon {

    width: 120px;

    height: 120px;

    margin: auto;

    background: #2563eb;

    color: white;

    border-radius: 50%;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 55px;
}


.profile-card h2 {

    margin: 20px 0 5px;

    font-size: 28px;
}


.role {

    color: #6b7280;

    margin-bottom: 25px;
}


/* Information */

.info {

    text-align: left;

    margin-top: 20px;
}


.info-box {

    background: #f8fafc;

    border: 1px solid #e5e7eb;

    padding: 16px;

    border-radius: 8px;

    margin-bottom: 12px;
}


.label {

    color: #6b7280;

    font-size: 13px;

    margin-bottom: 6px;
}


.value {

    font-weight: bold;

    font-size: 16px;

    word-break: break-word;
}


/* Buttons */

.buttons {

    margin-top: 28px;

    text-align: center;
}


.btn {

    display: inline-block;

    padding: 12px 20px;

    margin: 5px;

    border-radius: 6px;

    color: white;

    text-decoration: none;

    font-weight: bold;
}


.dashboard {

    background: #2563eb;
}


.logout-btn {

    background: #dc2626;
}


/* Mobile */

@media (max-width: 600px) {

    .header {

        padding: 15px;

    }

    .header h1 {

        font-size: 18px;

    }

    .container {

        width: 92%;

        margin: 25px auto;

    }

    .profile-card {

        padding: 22px;

    }

}

</style>

</head>


<body>


<!-- Header -->

<div class="header">

<h1>
Student Management System
</h1>


<a
href="http://localhost/Student%20Management%20System/logout.php"
class="logout"
>
Logout
</a>

</div>


<!-- Profile Container -->

<div class="container">


<div class="profile-card">


<!-- Admin Icon -->

<div class="admin-icon">

👤

</div>


<h2>
Admin
</h2>


<div class="role">
System Administrator
</div>


<!-- Admin Information -->

<div class="info">


<div class="info-box">

<div class="label">
Username
</div>

<div class="value">

<?php

if (isset($_SESSION["admin_username"]) &&
    $_SESSION["admin_username"] !== "") {

    echo htmlspecialchars(
        $_SESSION["admin_username"]
    );

} else {

    echo "Admin";

}

?>

</div>

</div>


<div class="info-box">

<div class="label">
Account Type
</div>

<div class="value">
Administrator
</div>

</div>


<div class="info-box">

<div class="label">
System Access
</div>

<div class="value">
Student Management System
</div>

</div>


<div class="info-box">

<div class="label">
Status
</div>

<div class="value">
Active
</div>

</div>


</div>


<!-- Buttons -->

<div class="buttons">


<a
href="http://localhost/Student%20Management%20System/dashboard.php"
class="btn dashboard"
>
← Back to Dashboard
</a>


<a
href="http://localhost/Student%20Management%20System/logout.php"
class="btn logout-btn"
>
🚪 Logout
</a>


</div>


</div>


</div>


</body>

</html>