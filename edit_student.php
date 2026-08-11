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


/* Check ID */

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {

    header("Location: view_students.php");
    exit();
}

$id = intval($_GET["id"]);


/* Get student */

$result = mysqli_query(
    $conn,
    "SELECT * FROM students WHERE id = $id"
);

if (!$result || mysqli_num_rows($result) == 0) {

    die("Student not found.");
}

$student = mysqli_fetch_assoc($result);

$message = "";


/* Update Student */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $student_name = trim($_POST["student_name"]);
    $age = trim($_POST["age"]);
    $gender = trim($_POST["gender"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);

    $student_name_safe =
        mysqli_real_escape_string($conn, $student_name);

    $age_safe =
        mysqli_real_escape_string($conn, $age);

    $gender_safe =
        mysqli_real_escape_string($conn, $gender);

    $email_safe =
        mysqli_real_escape_string($conn, $email);

    $phone_safe =
        mysqli_real_escape_string($conn, $phone);


    /* Existing photo */

    $photo_name = $student["photo"];


    /* New photo */

    if (isset($_FILES["photo"]) &&
        $_FILES["photo"]["error"] === UPLOAD_ERR_OK) {

        $upload_dir = "uploads/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $original_name =
            basename($_FILES["photo"]["name"]);

        $extension =
            strtolower(
                pathinfo(
                    $original_name,
                    PATHINFO_EXTENSION
                )
            );

        $allowed =
            array("jpg", "jpeg", "png", "gif", "webp");

        if (in_array($extension, $allowed)) {

            $new_name =
                time() . "_" .
                uniqid() . "." .
                $extension;

            $target =
                $upload_dir . $new_name;

            if (move_uploaded_file(
                $_FILES["photo"]["tmp_name"],
                $target
            )) {

                /* Delete old photo */

                if (!empty($student["photo"])) {

                    $old_photo =
                        $upload_dir .
                        $student["photo"];

                    if (file_exists($old_photo)) {
                        unlink($old_photo);
                    }
                }

                $photo_name = $new_name;
            }
        }
    }


    /* Update */

    $update_sql = "
        UPDATE students SET

        student_name = '$student_name_safe',
        age = '$age_safe',
        gender = '$gender_safe',
        email = '$email_safe',
        phone = '$phone_safe',
        photo = '" .
        mysqli_real_escape_string(
            $conn,
            $photo_name
        ) . "'

        WHERE id = $id
    ";


    if (mysqli_query($conn, $update_sql)) {

        header(
            "Location: student_details.php?id=" .
            $id
        );

        exit();

    } else {

        $message =
            "Error updating student: " .
            mysqli_error($conn);
    }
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

<title>Edit Student</title>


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


.container {

    width: 95%;

    max-width: 750px;

    margin: 35px auto;
}


.form-card {

    background: white;

    padding: 30px;

    border-radius: 12px;

    box-shadow:
        0 5px 20px rgba(0,0,0,0.08);
}


.form-card h2 {

    margin-top: 0;

    text-align: center;
}


.form-group {

    margin-bottom: 18px;
}


.form-group label {

    display: block;

    margin-bottom: 7px;

    font-weight: bold;
}


.form-group input,
.form-group select {

    width: 100%;

    padding: 12px;

    border: 1px solid #d1d5db;

    border-radius: 6px;

    font-size: 15px;
}


.current-photo {

    display: block;

    width: 120px;

    height: 120px;

    object-fit: cover;

    border-radius: 50%;

    margin: 10px auto 20px;

    border: 4px solid #e5e7eb;
}


.buttons {

    text-align: center;

    margin-top: 25px;
}


.btn {

    display: inline-block;

    padding: 11px 20px;

    border: none;

    border-radius: 6px;

    color: white;

    text-decoration: none;

    cursor: pointer;

    margin: 4px;

    font-size: 14px;
}


.update {

    background: #2563eb;
}


.back {

    background: #6b7280;
}


.error {

    background: #fee2e2;

    color: #991b1b;

    padding: 12px;

    border-radius: 6px;

    margin-bottom: 20px;

    text-align: center;
}


@media (max-width: 600px) {

    .container {

        width: 92%;
    }

    .form-card {

        padding: 20px;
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


<div class="form-card">


<h2>
✏️ Edit Student
</h2>


<?php

if ($message != "") {

?>

<div class="error">

<?php

echo htmlspecialchars($message);

?>

</div>

<?php

}

?>


<form
method="POST"
action=""
enctype="multipart/form-data"
>


<div class="form-group">

<label>
Student Name
</label>

<input
type="text"
name="student_name"
value="<?php
echo htmlspecialchars(
    $student["student_name"]
);
?>"
required
>

</div>


<div class="form-group">

<label>
Age
</label>

<input
type="number"
name="age"
value="<?php
echo htmlspecialchars(
    $student["age"]
);
?>"
required
>

</div>


<div class="form-group">

<label>
Gender
</label>

<select
name="gender"
required
>

<option value="">
Select Gender
</option>

<option
value="Male"
<?php
if ($student["gender"] == "Male")
echo "selected";
?>
>
Male
</option>

<option
value="Female"
<?php
if ($student["gender"] == "Female")
echo "selected";
?>
>
Female
</option>

<option
value="Other"
<?php
if ($student["gender"] == "Other")
echo "selected";
?>
>
Other
</option>

</select>

</div>


<div class="form-group">

<label>
Email
</label>

<input
type="email"
name="email"
value="<?php
echo htmlspecialchars(
    $student["email"]
);
?>"
required
>

</div>


<div class="form-group">

<label>
Phone Number
</label>

<input
type="text"
name="phone"
value="<?php
echo htmlspecialchars(
    $student["phone"]
);
?>"
required
>

</div>


<div class="form-group">

<label>
Current Photo
</label>


<?php

if (!empty($student["photo"])) {

?>

<img
src="uploads/<?php
echo htmlspecialchars(
    $student["photo"]
);
?>"
class="current-photo"
alt="Student Photo"
>

<?php

} else {

?>

<p style="text-align:center;">
No photo uploaded
</p>

<?php

}

?>

</div>


<div class="form-group">

<label>
Change Photo
</label>

<input
type="file"
name="photo"
accept="image/*"
>

</div>


<div class="buttons">


<button
type="submit"
class="btn update"
>
💾 Update Student
</button>


<a
href="student_details.php?id=<?php
echo $student["id"];
?>"
class="btn back"
>
← Cancel
</a>


</div>


</form>


</div>


</div>


</body>

</html>