
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db.php';

$books = mysqli_query($conn, "SELECT * FROM books WHERE available > 0");
$students = mysqli_query($conn, "SELECT * FROM students");

if (isset($_POST['issue'])) {
    $book_id = $_POST['book_id'];
    $student_id = $_POST['student_id'];
    $issue_date = date('Y-m-d');
    $return_date = $_POST['return_date'];

    $check = mysqli_prepare($conn, "SELECT available FROM books WHERE id = ?");
    mysqli_stmt_bind_param($check, "i", $book_id);
    mysqli_stmt_execute($check);
    $result = mysqli_stmt_get_result($check);
    $book = mysqli_fetch_assoc($result);

    if ($book && $book['available'] > 0) {
        $status = "Issued";

        $stmt = mysqli_prepare($conn, "INSERT INTO issued_books (book_id, student_id, issue_date, return_date, status) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iisss", $book_id, $student_id, $issue_date, $return_date, $status);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_query($conn, "UPDATE books SET available = available - 1 WHERE id = $book_id AND available > 0");
            echo "Book issued successfully!";
        } else {
            echo "Error issuing book.";
        }
    } else {
        echo "This book is not available.";
    }
}
?>

<h2>Issue a Book</h2>

<form method="POST">

<label>Select Book:</label>
<select name="book_id" required>
<option value="">Choose a Book</option>

<?php while ($book = mysqli_fetch_assoc($books)) { ?>
<option value="<?php echo $book['id']; ?>">
<?php echo htmlspecialchars($book['book_name']); ?>
</option>
<?php } ?>

</select>

<br><br>

<label>Select Student:</label>
<select name="student_id" required>
<option value="">Choose a Student</option>

<?php while ($student = mysqli_fetch_assoc($students)) { ?>
<option value="<?php echo $student['id']; ?>">
<?php echo htmlspecialchars($student['student_name']); ?>
</option>
<?php } ?>

</select>

<br><br>

<label>Expected Return Date:</label>
<input type="date" name="return_date" required>

<br><br>

<button type="submit" name="issue">Issue Book</button>

</form>

