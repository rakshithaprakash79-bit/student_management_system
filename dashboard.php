<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION["admin_logged_in"]) ||
    $_SESSION["admin_logged_in"] !== true) {

    header("Location: login.php");
    exit();
}

include "db.php";


/* Total Students */

$total_students = 0;

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM students"
);

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $total_students = $row["total"];
}


/* Male Students */

$male_students = 0;

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM students
     WHERE gender='Male'"
);

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $male_students = $row["total"];
}


/* Female Students */

$female_students = 0;

$result = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM students
     WHERE gender='Female'"
);

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $female_students = $row["total"];
}


/* Recent Students */

$recent_result = mysqli_query(
    $conn,
    "SELECT *
     FROM students
     ORDER BY id DESC
     LIMIT 5"
);

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0"
>

<title>Admin Dashboard</title>

<style>

* {
    box-sizing: border-box;
}

body {

    margin: 0;

    font-family: Arial, sans-serif;

    background: #f5f7fb;

    color: #1f2937;
}


/* Sidebar */

.sidebar {

    position: fixed;

    left: 0;

    top: 0;

    width: 240px;

    height: 100vh;

    background: #111827;

    padding: 25px 15px;

    overflow-y: auto;
}

.logo {

    color: white;

    text-align: center;

    font-size: 20px;

    font-weight: bold;

    margin-bottom: 35px;
}

.menu-title {

    color: #9ca3af;

    font-size: 12px;

    padding: 10px 15px;
}

.menu a {

    display: block;

    color: #d1d5db;

    text-decoration: none;

    padding: 13px 15px;

    border-radius: 7px;

    margin-bottom: 7px;
}

.menu a:hover {

    background: #2563eb;

    color: white;
}

.logout-menu a {

    background: #dc2626;

    color: white;
}


/* Main */

.main {

    margin-left: 240px;

    min-height: 100vh;
}


/* Topbar */

.topbar {

    height: 75px;

    background: white;

    border-bottom: 1px solid #e5e7eb;

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 0 35px;
}

.topbar h1 {

    margin: 0;

    font-size: 23px;
}

.admin-name {

    color: #2563eb;

    font-weight: bold;
}


/* Content */

.content {

    padding: 35px;
}


/* Welcome */

.welcome {

    background: white;

    padding: 25px 30px;

    border-radius: 12px;

    margin-bottom: 25px;

    border: 1px solid #e5e7eb;
}

.welcome h2 {

    margin: 0 0 8px;
}

.welcome p {

    margin: 0;

    color: #6b7280;
}


/* Statistics */

.stats {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 20px;

    margin-bottom: 35px;
}

.stat-card {

    background: white;

    padding: 25px;

    border-radius: 12px;

    border: 1px solid #e5e7eb;

    text-align: center;
}

.stat-icon {

    font-size: 35px;

    margin-bottom: 8px;
}

.stat-card h3 {

    margin: 5px 0;

    font-size: 30px;
}

.stat-card p {

    margin: 0;

    color: #6b7280;
}


/* Student Management */

.section-title {

    margin-bottom: 18px;
}

.section-title h2 {

    margin: 0;
}

.actions {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 20px;

    margin-bottom: 35px;
}

.action-card {

    background: white;

    padding: 28px;

    border-radius: 12px;

    border: 1px solid #e5e7eb;

    text-align: center;
}

.action-icon {

    font-size: 40px;
}

.action-card p {

    color: #6b7280;

    min-height: 40px;
}

.action-card a {

    display: inline-block;

    margin-top: 15px;

    padding: 11px 20px;

    border-radius: 6px;

    color: white;

    text-decoration: none;

    font-weight: bold;
}

.btn-blue {

    background: #2563eb;
}

.btn-green {

    background: #16a34a;
}

.btn-orange {

    background: #f59e0b;
}


/* Recent Students */

.recent-box {

    background: white;

    border-radius: 12px;

    border: 1px solid #e5e7eb;

    padding: 25px;
}

.recent-header {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 20px;
}

.recent-header h2 {

    margin: 0;
}

.view-all {

    color: #2563eb;

    text-decoration: none;

    font-weight: bold;
}

.recent-table {

    overflow-x: auto;
}

.recent-table table {

    width: 100%;

    border-collapse: collapse;

    min-width: 700px;
}

.recent-table th {

    text-align: left;

    padding: 12px;

    background: #f3f4f6;

    color: #374151;
}

.recent-table td {

    padding: 12px;

    border-bottom: 1px solid #e5e7eb;
}

.recent-photo {

    width: 50px;

    height: 50px;

    object-fit: cover;

    border-radius: 50%;

    border: 2px solid #e5e7eb;
}

.details-btn {

    display: inline-block;

    padding: 8px 12px;

    background: #2563eb;

    color: white;

    text-decoration: none;

    border-radius: 5px;

    font-size: 13px;
}

.no-students {

    text-align: center;

    color: #6b7280;

    padding: 25px;
}


/* Mobile */

@media (max-width: 1000px) {

    .stats,
    .actions {

        grid-template-columns: 1fr;

    }

}

@media (max-width: 700px) {

    .sidebar {

        position: relative;

        width: 100%;

        height: auto;

    }

    .main {

        margin-left: 0;

    }

    .topbar {

        padding: 0 20px;

    }

    .content {

        padding: 20px;

    }

}

</style>

</head>

<body>


<!-- Sidebar -->

<div class="sidebar">

<div class="logo">

🎓 Student Management

</div>


<div class="menu-title">

MAIN MENU

</div>


<div class="menu">

<a href="dashboard.php">
🏠 Dashboard
</a>

<a href="add_student.php">
➕ Add Student
</a>

<a href="view_students.php">
👨‍🎓 View Students
</a>

<a href="view_students.php">
✏️ Manage Students
</a>

</div>


<div class="menu-title">

ACCOUNT

</div>


<div class="menu">

<a href="admin_profile.php">
👤 Admin Profile
</a>

</div>


<div class="menu logout-menu">

<a href="logout.php">
🚪 Logout
</a>

</div>

</div>


<!-- Main -->

<div class="main">


<div class="topbar">

<h1>
Admin Dashboard
</h1>

<div>

Welcome,

<span class="admin-name">
Admin
</span>

</div>

</div>


<div class="content">


<div class="welcome">

<h2>
Welcome to Admin Dashboard 👋
</h2>

<p>
Manage students and maintain student records from one place.
</p>

</div>


<!-- Statistics -->

<div class="stats">


<div class="stat-card">

<div class="stat-icon">
👨‍🎓
</div>

<h3>
<?php echo $total_students; ?>
</h3>

<p>
Total Students
</p>

</div>


<div class="stat-card">

<div class="stat-icon">
👨
</div>

<h3>
<?php echo $male_students; ?>
</h3>

<p>
Male Students
</p>

</div>


<div class="stat-card">

<div class="stat-icon">
👩
</div>

<h3>
<?php echo $female_students; ?>
</h3>

<p>
Female Students
</p>

</div>

</div>


<!-- Student Management -->

<div class="section-title">

<h2>
Student Management
</h2>

</div>


<div class="actions">


<div class="action-card">

<div class="action-icon">
➕
</div>

<h3>
Add New Student
</h3>

<p>
Register a new student with personal details and photo.
</p>

<a
href="add_student.php"
class="btn-green"
>
Add Student
</a>

</div>


<div class="action-card">

<div class="action-icon">
👨‍🎓
</div>

<h3>
View Students
</h3>

<p>
View all registered students and their information.
</p>

<a
href="view_students.php"
class="btn-blue"
>
View Students
</a>

</div>


<div class="action-card">

<div class="action-icon">
✏️
</div>

<h3>
Manage Students
</h3>

<p>
Edit, delete, view and print student records.
</p>

<a
href="view_students.php"
class="btn-orange"
>
Manage Students
</a>

</div>


</div>


<!-- Recent Students -->

<div class="recent-box">


<div class="recent-header">

<h2>
Recent Students
</h2>

<a
href="view_students.php"
class="view-all"
>
View All →
</a>

</div>


<div class="recent-table">


<?php

if ($recent_result &&
    mysqli_num_rows($recent_result) > 0) {

?>


<table>

<tr>

<th>
Photo
</th>

<th>
ID
</th>

<th>
Name
</th>

<th>
Email
</th>

<th>
Phone
</th>

<th>
Action
</th>

</tr>


<?php

while ($recent =
    mysqli_fetch_assoc($recent_result)) {

?>


<tr>


<td>

<?php

if (!empty($recent["photo"])) {

?>

<img
src="uploads/<?php
echo htmlspecialchars($recent["photo"]);
?>"
class="recent-photo"
alt="Student Photo"
>

<?php

} else {

?>

<span>
👤
</span>

<?php

}

?>

</td>


<td>

<?php
echo htmlspecialchars($recent["id"]);
?>

</td>


<td>

<?php
echo htmlspecialchars(
    $recent["student_name"]
);
?>

</td>


<td>

<?php
echo htmlspecialchars(
    $recent["email"]
);
?>

</td>


<td>

<?php
echo htmlspecialchars(
    $recent["phone"]
);
?>

</td>


<td>

<a
href="student_details.php?id=<?php
echo $recent["id"];
?>"
class="details-btn"
>
👁️ View
</a>

</td>


</tr>


<?php

}

?>


</table>


<?php

} else {

?>

<div class="no-students">

No students added yet.

</div>

<?php

}

?>


</div>

</div>


</div>

</div>


</body>

</html>