<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db.php';

$books = mysqli_query($conn, "SELECT * FROM books WHERE available > 0");
$students = mysqli_query($conn, "SELECT * FROM students");

$message = "";

if (isset($_POST['issue'])) {
    $book_id = $_POST['book_id'];
    $student_id = $_POST['student_id'];
    $issued_date = date('Y-m-d');
    $return_date = $_POST['return_date'];

    $check = mysqli_prepare($conn, "SELECT available FROM books WHERE id = ?");
    mysqli_stmt_bind_param($check, "i", $book_id);
    mysqli_stmt_execute($check);
    $result = mysqli_stmt_get_result($check);
    $book = mysqli_fetch_assoc($result);

    if ($book && $book['available'] > 0) {
        $stmt = mysqli_prepare($conn, "INSERT INTO issued_books (book_id, student_id, issued_date, return_date, status) VALUES (?, ?, ?, ?, 'Issued')");
        mysqli_stmt_bind_param($stmt, "iiss", $book_id, $student_id, $issued_date, $return_date);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_query($conn, "UPDATE books SET available = available - 1 WHERE id = $book_id");
            $message = "Book issued successfully!";
        } else {
            $message = "Unable to issue book.";
        }
    } else {
        $message = "Book is not available.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Issue Book</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="issue-page">

<div class="issue-container">

    <div class="issue-banner"></div>

    <h2>Issue a Book</h2>

    <?php if ($message != "") { ?>
        <p><?php echo $message; ?></p>
    <?php } ?>

    <form method="POST">

        <label>Select Book</label>
        <select name="book_id" required>
            <option value="">Choose a Book</option>
            <?php while ($book = mysqli_fetch_assoc($books)) { ?>
                <option value="<?php echo $book['id']; ?>">
                    <?php echo htmlspecialchars($book['book_name']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Select Student</label>
        <select name="student_id" required>
            <option value="">Choose a Student</option>
            <?php while ($student = mysqli_fetch_assoc($students)) { ?>
                <option value="<?php echo $student['id']; ?>">
                    <?php echo htmlspecialchars($student['student_name']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Expected Return Date</label>
        <input type="date" name="return_date" required>

        <button type="submit" name="issue">Issue Book</button>

    </form>

    <p><a href="dashboard.php">Back to Dashboard</a></p>

</div>
</body>
</html>