
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db.php';

$id = $_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    die("Student not found.");
}

if (isset($_POST['update'])) {
    $student_name = $_POST['student_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];

    $update = mysqli_prepare($conn,
        "UPDATE students SET student_name=?, email=?, phone=?, department=? WHERE id=?");

    mysqli_stmt_bind_param($update, "ssssi",
        $student_name, $email, $phone, $department, $id);

    if (mysqli_stmt_execute($update)) {
        header("Location: students.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="edit-student-page">

<div class="edit-student-container">

    <div class="edit-student-banner"></div>

    <h2>Edit Student</h2>

    <form method="POST">

        <label>Student Name</label>
        <input type="text" name="student_name"
        value="<?php echo htmlspecialchars($student['student_name']); ?>" required>

        <label>Email</label>
        <input type="email" name="email"
        value="<?php echo htmlspecialchars($student['email']); ?>" required>

        <label>Phone</label>
        <input type="text" name="phone"
        value="<?php echo htmlspecialchars($student['phone']); ?>" required>

        <label>Department</label>
        <input type="text" name="department"
        value="<?php echo htmlspecialchars($student['department']); ?>" required>

        <button type="submit" name="update">Update Student</button>

    </form>

    <p><a href="students.php">Back to Manage Students</a></p>

</div>

</body>
</html>
