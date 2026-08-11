<?php

session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION["admin_logged_in"]) ||
    $_SESSION["admin_logged_in"] !== true) {

    header("Location: login.php");
    exit();
}

include "db.php";

$search = "";

if (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
}

$search_safe = mysqli_real_escape_string($conn, $search);

if ($search != "") {

    $sql = "SELECT * FROM students
            WHERE student_name LIKE '%$search_safe%'
            OR phone LIKE '%$search_safe%'
            OR email LIKE '%$search_safe%'
            ORDER BY id DESC";

} else {

    $sql = "SELECT * FROM students
            ORDER BY id DESC";
}

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>View Students</title>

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
    font-size: 23px;
}

.logout {
    background: #dc2626;
    color: white;
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 6px;
}

.container {
    width: 95%;
    max-width: 1400px;
    margin: 30px auto;
}

.back {
    display: inline-block;
    background: #374151;
    color: white;
    text-decoration: none;
    padding: 10px 18px;
    border-radius: 6px;
    margin-bottom: 20px;
}

.box {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.box h2 {
    margin-top: 0;
}

/* Search */

.search-form {
    display: flex;
    gap: 10px;
    margin-bottom: 25px;
}

.search-form input {
    flex: 1;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 15px;
}

.search-btn {
    background: #2563eb;
    color: white;
    border: none;
    padding: 12px 22px;
    border-radius: 6px;
    cursor: pointer;
}

.clear-btn {
    background: #6b7280;
    color: white;
    text-decoration: none;
    padding: 12px 18px;
    border-radius: 6px;
}

/* Table */

.table-container {
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 1200px;
    border-collapse: collapse;
}

th {
    background: #2563eb;
    color: white;
    padding: 13px;
}

td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

tr:hover {
    background: #f8fafc;
}

/* Photo */

.student-photo {
    width: 65px;
    height: 65px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid #ddd;
}

/* Buttons */

.btn {
    display: inline-block;
    color: white;
    text-decoration: none;
    padding: 8px 11px;
    border-radius: 5px;
    margin: 2px;
    font-size: 13px;
}

.view {
    background: #16a34a;
}

.edit {
    background: #f59e0b;
}

.delete {
    background: #dc2626;
}

.print {
    background: #2563eb;
}

.no-result {
    text-align: center;
    padding: 25px;
    color: #666;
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
        width: 94%;
    }

    .search-form {
        flex-direction: column;
    }

}

</style>

</head>

<body>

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


<div class="container">

<a
href="dashboard.php"
class="back"
>
← Dashboard
</a>


<div class="box">

<h2>
Student Details
</h2>


<form
method="GET"
action="view_students.php"
class="search-form"
>

<input
type="text"
name="search"
placeholder="Search by student name, phone or email"
value="<?php echo htmlspecialchars($search); ?>"
>

<button
type="submit"
class="search-btn"
>
🔍 Search
</button>


<?php

if ($search != "") {

?>

<a
href="view_students.php"
class="clear-btn"
>
Clear
</a>

<?php

}

?>

</form>


<div class="table-container">

<table>

<tr>

<th>ID</th>

<th>Photo</th>

<th>Name</th>

<th>Age</th>

<th>Gender</th>

<th>Email</th>

<th>Phone</th>

<th>Action</th>

</tr>


<?php

if ($result &&
    mysqli_num_rows($result) > 0) {

    while ($row =
        mysqli_fetch_assoc($result)) {

?>

<tr>

<td>

<?php
echo htmlspecialchars($row["id"]);
?>

</td>


<td>

<?php

if (!empty($row["photo"])) {

?>

<img
src="uploads/<?php
echo htmlspecialchars($row["photo"]);
?>"
class="student-photo"
alt="Student Photo"
>

<?php

} else {

echo "No Photo";

}

?>

</td>


<td>

<?php
echo htmlspecialchars($row["student_name"]);
?>

</td>


<td>

<?php
echo htmlspecialchars($row["age"]);
?>

</td>


<td>

<?php
echo htmlspecialchars($row["gender"]);
?>

</td>


<td>

<?php
echo htmlspecialchars($row["email"]);
?>

</td>


<td>

<?php
echo htmlspecialchars($row["phone"]);
?>

</td>


<td>

<!-- View Details -->

<a
href="student_details.php?id=<?php echo $row["id"]; ?>"
class="btn view"
>
👁️ View Details
</a>


<!-- Edit -->

<a
href="edit_student.php?id=<?php echo $row["id"]; ?>"
class="btn edit"
>
✏️ Edit
</a>


<!-- Delete -->

<a
href="delete_student.php?id=<?php echo $row["id"]; ?>"
class="btn delete"
onclick="return confirm('Are you sure you want to delete this student?');"
>
🗑️ Delete
</a>


<!-- Print -->

<a
href="student_report.php?id=<?php echo $row["id"]; ?>"
class="btn print"
>
🖨️ Print
</a>

</td>

</tr>


<?php

    }

} else {

?>

<tr>

<td
colspan="8"
class="no-result"
>

No students found.

</td>

</tr>

<?php

}

?>

</table>

</div>

</div>

</div>

</body>

</html>