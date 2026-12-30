
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db.php';

if (!isset($_GET['id'])) {
    die("Student ID is missing.");
}

$id = (int) $_GET['id'];

// Check whether the student has any issue records
$check = mysqli_prepare(
    $conn,
    "SELECT COUNT(*) AS total FROM issued_books WHERE student_id = ?"
);

mysqli_stmt_bind_param($check, "i", $id);
mysqli_stmt_execute($check);

$result = mysqli_stmt_get_result($check);
$row = mysqli_fetch_assoc($result);

if ($row['total'] > 0) {
    die("This student has book issue records and cannot be deleted.");
}

$stmt = mysqli_prepare($conn, "DELETE FROM students WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: students.php");
    exit();
} else {
    echo "Error deleting student.";
}
?>
