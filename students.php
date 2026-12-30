
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db.php';

$message = "";

if (isset($_POST['add_student'])) {

    $student_name = $_POST['student_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];

    $stmt = mysqli_prepare($conn,
        "INSERT INTO students (student_name, email, phone, department)
         VALUES (?, ?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "ssss",
        $student_name, $email, $phone, $department);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['student_message'] = "Student added successfully!";
    } else {
        $_SESSION['student_message'] = "Unable to add student.";
    }

    header("Location: students.php");
    exit();
}

if (isset($_SESSION['student_message'])) {
    $message = $_SESSION['student_message'];
    unset($_SESSION['student_message']);
}

$result = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Students</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="students-page">

<div class="students-container">

    <div class="students-photo"></div>

    <h2>Manage Students</h2>

    <?php if ($message != "") { ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <div class="students-card">

        <h3>Add New Student</h3>

        <form method="POST" class="students-form">

            <label>Student Name</label>
            <input type="text" name="student_name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Phone</label>
            <input type="text" name="phone" required>

            <label>Department</label>
            <input type="text" name="department" required>

            <button type="submit" name="add_student"
                    class="students-button">Add Student</button>

        </form>

    </div>

    <div class="students-card">

        <h3>Student Details</h3>

        <table class="students-table">

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Department</th>
                <th>Action</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                <td><?php echo htmlspecialchars($row['department']); ?></td>

                <td>
    <a class="student-edit"
       href="edit_student.php?id=<?php echo $row['id']; ?>">
       Edit
    </a>

    <a class="student-delete"
       href="delete_student.php?id=<?php echo $row['id']; ?>"
       onclick="return confirm('Are you sure you want to delete this student?');">
       Delete
    </a>
</td>
            </tr>

            <?php } ?>

        </table>

    </div>

    <p><a href="dashboard.php">Back to Dashboard</a></p>

</div>

</body>
</html>
