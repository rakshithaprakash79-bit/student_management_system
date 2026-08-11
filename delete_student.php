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

/* Get photo before deleting */
$result = mysqli_query(
    $conn,
    "SELECT photo FROM students WHERE id = $id"
);

if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: view_students.php");
    exit();
}

$student = mysqli_fetch_assoc($result);

/* Delete student */
$delete = mysqli_query(
    $conn,
    "DELETE FROM students WHERE id = $id"
);

/* Delete photo */
if ($delete && !empty($student["photo"])) {

    $photo = "uploads/" . $student["photo"];

    if (file_exists($photo)) {
        unlink($photo);
    }
}

header("Location: view_students.php");
exit();

?>