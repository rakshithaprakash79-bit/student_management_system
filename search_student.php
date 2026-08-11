<?php
include "db.php";

$result = null;

if (isset($_POST['search'])) {

    $name = $_POST['student_name'];

    $sql = "SELECT * FROM students
            WHERE student_name LIKE '%$name%'";

    $result = mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Search Student</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        .header {
            background: #1f2937;
            color: white;
            padding: 20px 40px;
            text-align: center;
        }

        .container {
            width: 90%;
            max-width: 900px;
            margin: 40px auto;
        }

        .search-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        input {
            padding: 11px;
            width: 60%;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .search-btn {
            padding: 11px 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .student {
            background: white;
            margin-top: 25px;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .student p {
            padding: 8px;
            border-bottom: 1px solid #eee;
        }

        .not-found {
            text-align: center;
            margin-top: 25px;
            color: #dc2626;
        }

        .bottom {
            text-align: center;
            margin-top: 30px;
        }

        .bottom a {
            display: inline-block;
            margin: 5px;
            padding: 10px 18px;
            background: #374151;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

    </style>

</head>

<body>

    <div class="header">

        <h1>Search Student</h1>

    </div>


    <div class="container">

        <div class="search-box">

            <form method="POST" action="search_student.php">

                <input
                    type="text"
                    name="student_name"
                    placeholder="Enter student name"
                    required
                >

                <button
                    type="submit"
                    name="search"
                    class="search-btn">
                    Search
                </button>

            </form>

        </div>


        <?php

        if ($result) {

            if (mysqli_num_rows($result) > 0) {

                while ($row = mysqli_fetch_assoc($result)) {

        ?>

        <div class="student">

            <h2><?php echo $row['student_name']; ?></h2>

            <p>
                <b>ID:</b>
                <?php echo $row['id']; ?>
            </p>

            <p>
                <b>Age:</b>
                <?php echo $row['age']; ?>
            </p>

            <p>
                <b>Gender:</b>
                <?php echo $row['gender']; ?>
            </p>

            <p>
                <b>Email:</b>
                <?php echo $row['email']; ?>
            </p>

            <p>
                <b>Phone:</b>
                <?php echo $row['phone']; ?>
            </p>

        </div>

        <?php

                }

            } else {

                echo "<div class='not-found'>
                        <h3>Student not found.</h3>
                      </div>";

            }
        }

        ?>


        <div class="bottom">

            <a href="dashboard.php">
                Back to Dashboard
            </a>

            <a href="view_students.php">
                View Students
            </a>

            <a href="index.php">
                Home
            </a>

        </div>

    </div>

</body>

</html>