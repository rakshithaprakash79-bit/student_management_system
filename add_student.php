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

$message = "";
$message_type = "";


/* Add Student */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $student_name = trim($_POST["student_name"] ?? "");
    $age          = trim($_POST["age"] ?? "");
    $gender       = trim($_POST["gender"] ?? "");
    $email        = trim($_POST["email"] ?? "");
    $phone        = trim($_POST["phone"] ?? "");

    if ($student_name === "" ||
        $age === "" ||
        $gender === "" ||
        $email === "" ||
        $phone === "") {

        $message = "Please fill all required fields.";
        $message_type = "error";

    } else {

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

        $photo_name = "";


        /* Photo Upload */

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
                array(
                    "jpg",
                    "jpeg",
                    "png",
                    "gif",
                    "webp"
                );

            if (in_array($extension, $allowed)) {

                $photo_name =
                    time() . "_" .
                    uniqid() . "." .
                    $extension;

                $target =
                    $upload_dir . $photo_name;

                if (!move_uploaded_file(
                    $_FILES["photo"]["tmp_name"],
                    $target
                )) {

                    $photo_name = "";
                }
            }
        }


        /* Insert */

        $photo_safe =
            mysqli_real_escape_string(
                $conn,
                $photo_name
            );

        $sql = "
            INSERT INTO students
            (
                student_name,
                age,
                gender,
                email,
                phone,
                photo
            )
            VALUES
            (
                '$student_name_safe',
                '$age_safe',
                '$gender_safe',
                '$email_safe',
                '$phone_safe',
                '$photo_safe'
            )
        ";


        if (mysqli_query($conn, $sql)) {

            $message = "Student successfully added.";
            $message_type = "success";

        } else {

            $message =
                "Error: " . mysqli_error($conn);

            $message_type = "error";
        }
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

<title>Add Student</title>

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

    text-align: center;

    margin-top: 0;

    margin-bottom: 25px;
}

.form-group {

    margin-bottom: 18px;
}

.form-group label {

    display: block;

    font-weight: bold;

    margin-bottom: 7px;
}

.form-group input,
.form-group select {

    width: 100%;

    padding: 12px;

    border: 1px solid #d1d5db;

    border-radius: 6px;

    font-size: 15px;
}

.form-group input:focus,
.form-group select:focus {

    outline: none;

    border-color: #2563eb;
}

.message {

    padding: 12px;

    border-radius: 6px;

    margin-bottom: 20px;

    text-align: center;

    font-weight: bold;
}

.success {

    background: #dcfce7;

    color: #166534;
}

.error {

    background: #fee2e2;

    color: #991b1b;
}

.buttons {

    text-align: center;

    margin-top: 25px;
}

.btn {

    display: inline-block;

    padding: 12px 20px;

    margin: 5px;

    border: none;

    border-radius: 6px;

    color: white;

    text-decoration: none;

    cursor: pointer;

    font-weight: bold;
}

.add-btn {

    background: #16a34a;
}

.back-btn {

    background: #6b7280;
}

@media (max-width: 600px) {

    .header {

        padding: 15px;
    }

    .header h1 {

        font-size: 18px;
    }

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
➕ Add New Student
</h2>


<?php

if ($message !== "") {

?>

<div class="message <?php
echo $message_type;
?>">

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
Student Name *
</label>

<input
type="text"
name="student_name"
placeholder="Enter student name"
required
>

</div>


<div class="form-group">

<label>
Age *
</label>

<input
type="number"
name="age"
placeholder="Enter age"
min="1"
max="100"
required
>

</div>


<div class="form-group">

<label>
Gender *
</label>

<select
name="gender"
required
>

<option value="">
Select Gender
</option>

<option value="Male">
Male
</option>

<option value="Female">
Female
</option>

<option value="Other">
Other
</option>

</select>

</div>


<div class="form-group">

<label>
Email *
</label>

<input
type="email"
name="email"
placeholder="Enter email"
required
>

</div>


<div class="form-group">

<label>
Phone Number *
</label>

<input
type="text"
name="phone"
placeholder="Enter phone number"
required
>

</div>


<div class="form-group">

<label>
Student Photo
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
class="btn add-btn"
>
💾 Add Student
</button>

<a
href="dashboard.php"
class="btn back-btn"
>
← Back to Dashboard
</a>

</div>


</form>


</div>


</div>


</body>

</html>