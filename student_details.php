<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION["admin_logged_in"]) ||
    $_SESSION["admin_logged_in"] !== true) {

    header("Location: login.php");
    exit();
}

include "db.php";


/* Check Student ID */

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {

    header("Location: view_students.php");
    exit();
}

$id = intval($_GET["id"]);


/* Get Student */

$sql = "SELECT * FROM students WHERE id = $id";

$result = mysqli_query($conn, $sql);


if (!$result ||
    mysqli_num_rows($result) == 0) {

    die("Student not found.");
}


$student = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0"
>

<title>
Student Details
</title>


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

    max-width: 850px;

    margin: 35px auto;
}


/* Profile */

.profile-card {

    background: white;

    border-radius: 15px;

    padding: 35px;

    box-shadow:
        0 5px 20px rgba(0,0,0,0.08);
}


/* Profile Header */

.profile-header {

    text-align: center;

    border-bottom:
        1px solid #e5e7eb;

    padding-bottom: 25px;

    margin-bottom: 25px;
}


/* Photo */

.student-photo {

    width: 150px;

    height: 150px;

    object-fit: cover;

    border-radius: 50%;

    border: 5px solid #e5e7eb;

    margin-bottom: 15px;
}


/* No Photo */

.no-photo {

    width: 150px;

    height: 150px;

    border-radius: 50%;

    background: #e5e7eb;

    display: flex;

    align-items: center;

    justify-content: center;

    margin: 0 auto 15px;

    font-size: 55px;
}


.profile-header h2 {

    margin: 5px 0;

    font-size: 26px;
}

.profile-header p {

    color: #6b7280;

    margin: 5px 0;
}


/* Details */

.details {

    display: grid;

    grid-template-columns:
        1fr 1fr;

    gap: 15px;
}

.detail-box {

    background: #f8fafc;

    border: 1px solid #e5e7eb;

    padding: 17px;

    border-radius: 8px;
}

.detail-label {

    font-size: 13px;

    color: #6b7280;

    margin-bottom: 6px;
}

.detail-value {

    font-size: 16px;

    font-weight: bold;

    word-break: break-word;
}


/* Buttons */

.buttons {

    text-align: center;

    margin-top: 30px;
}

.btn {

    display: inline-block;

    padding: 11px 20px;

    margin: 5px;

    border-radius: 6px;

    color: white;

    text-decoration: none;
}

.back {

    background: #6b7280;
}

.edit {

    background: #f59e0b;
}

.print {

    background: #2563eb;
}


/* Mobile */

@media (max-width: 650px) {

    .details {

        grid-template-columns: 1fr;
    }

    .profile-card {

        padding: 20px;
    }

    .header {

        padding: 15px;
    }

    .header h1 {

        font-size: 18px;
    }

}


/* Print */

@media print {

    .header,
    .buttons {

        display: none;
    }

    body {

        background: white;
    }

    .container {

        width: 100%;

        max-width: 100%;

        margin: 0;
    }

    .profile-card {

        box-shadow: none;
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
href="logout.php"
class="logout"
>
Logout
</a>

</div>


<!-- Container -->

<div class="container">


<div class="profile-card">


<!-- Profile Header -->

<div class="profile-header">


<?php

if (!empty($student["photo"])) {

?>

<img
src="uploads/<?php
echo htmlspecialchars(
    $student["photo"]
);
?>"
class="student-photo"
alt="Student Photo"
>

<?php

} else {

?>

<div class="no-photo">
👤
</div>

<?php

}

?>


<h2>

<?php

echo htmlspecialchars(
    $student["student_name"]
);

?>

</h2>


<p>

Student ID:

<strong>

<?php

echo htmlspecialchars(
    $student["id"]
);

?>

</strong>

</p>


</div>


<!-- Student Information -->

<div class="details">


<div class="detail-box">

<div class="detail-label">
Student ID
</div>

<div class="detail-value">

<?php

echo htmlspecialchars(
    $student["id"]
);

?>

</div>

</div>


<div class="detail-box">

<div class="detail-label">
Student Name
</div>

<div class="detail-value">

<?php

echo htmlspecialchars(
    $student["student_name"]
);

?>

</div>

</div>


<div class="detail-box">

<div class="detail-label">
Age
</div>

<div class="detail-value">

<?php

echo htmlspecialchars(
    $student["age"]
);

?>

Years

</div>

</div>


<div class="detail-box">

<div class="detail-label">
Gender
</div>

<div class="detail-value">

<?php

echo htmlspecialchars(
    $student["gender"]
);

?>

</div>

</div>


<div class="detail-box">

<div class="detail-label">
Email
</div>

<div class="detail-value">

<?php

echo htmlspecialchars(
    $student["email"]
);

?>

</div>

</div>


<div class="detail-box">

<div class="detail-label">
Phone Number
</div>

<div class="detail-value">

<?php

echo htmlspecialchars(
    $student["phone"]
);

?>

</div>

</div>


</div>


<!-- Buttons -->

<div class="buttons">


<a
href="view_students.php"
class="btn back"
>
← Back to Students
</a>


<a
href="edit_student.php?id=<?php
echo $student["id"];
?>"
class="btn edit"
>
✏️ Edit Student
</a>


<a
href="student_report.php?id=<?php
echo $student["id"];
?>"
class="btn print"
>
🖨️ Print Report
</a>


</div>


</div>


</div>


</body>

</html>