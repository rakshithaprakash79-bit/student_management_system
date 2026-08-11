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

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: view_students.php");
    exit();
}

$id = intval($_GET["id"]);

$result = mysqli_query(
    $conn,
    "SELECT * FROM students WHERE id = $id"
);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Student not found.");
}

$student = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Student Report</title>

<style>

body {
    font-family: Arial, sans-serif;
    background: #f3f4f6;
    margin: 0;
    padding: 30px;
}

.report {
    background: white;
    max-width: 800px;
    margin: auto;
    padding: 35px;
    border: 1px solid #ddd;
}

.header {
    text-align: center;
    border-bottom: 2px solid #222;
    padding-bottom: 20px;
    margin-bottom: 25px;
}

.header h1 {
    margin: 0;
}

.header p {
    color: #666;
}

.photo {
    text-align: center;
    margin-bottom: 25px;
}

.photo img {
    width: 140px;
    height: 140px;
    object-fit: cover;
    border-radius: 50%;
    border: 3px solid #ddd;
}

.details {
    width: 100%;
    border-collapse: collapse;
}

.details th,
.details td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: left;
}

.details th {
    width: 35%;
    background: #f3f4f6;
}

.buttons {
    text-align: center;
    margin-top: 30px;
}

button,
a {
    display: inline-block;
    padding: 10px 18px;
    margin: 5px;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    cursor: pointer;
    color: white;
}

.print {
    background: #2563eb;
}

.back {
    background: #6b7280;
}

@media print {

    body {
        background: white;
        padding: 0;
    }

    .report {
        border: none;
    }

    .buttons {
        display: none;
    }

}

</style>

</head>

<body>

<div class="report">

<div class="header">

<h1>
Student Management System
</h1>

<h2>
Student Report
</h2>

<p>
Official Student Information
</p>

</div>


<div class="photo">

<?php

if (!empty($student["photo"])) {

?>

<img
src="uploads/<?php
echo htmlspecialchars($student["photo"]);
?>"
alt="Student Photo"
>

<?php

} else {

?>

<p>No Photo</p>

<?php

}

?>

</div>


<table class="details">

<tr>
<th>Student ID</th>
<td>
<?php echo htmlspecialchars($student["id"]); ?>
</td>
</tr>


<tr>
<th>Student Name</th>
<td>
<?php
echo htmlspecialchars($student["student_name"]);
?>
</td>
</tr>


<tr>
<th>Age</th>
<td>
<?php echo htmlspecialchars($student["age"]); ?>
</td>
</tr>


<tr>
<th>Gender</th>
<td>
<?php echo htmlspecialchars($student["gender"]); ?>
</td>
</tr>


<tr>
<th>Email</th>
<td>
<?php echo htmlspecialchars($student["email"]); ?>
</td>
</tr>


<tr>
<th>Phone Number</th>
<td>
<?php echo htmlspecialchars($student["phone"]); ?>
</td>
</tr>

</table>


<div class="buttons">

<button
class="print"
onclick="window.print()"
>
🖨️ Print Report
</button>

<a
href="student_details.php?id=<?php echo $student["id"]; ?>"
class="back"
>
← Back
</a>

</div>


</div>

</body>

</html>