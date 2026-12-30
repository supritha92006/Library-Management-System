
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db.php';

$message = "";

if (isset($_POST['return'])) {
    $issue_id = $_POST['issue_id'];

    $stmt = mysqli_prepare($conn, "SELECT book_id, status FROM issued_books WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $issue_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $issue = mysqli_fetch_assoc($result);

    if ($issue && $issue['status'] == 'Issued') {
        $update = mysqli_prepare($conn, "UPDATE issued_books SET status = 'Returned', return_date = CURDATE() WHERE id = ?");
        mysqli_stmt_bind_param($update, "i", $issue_id);

        if (mysqli_stmt_execute($update)) {
            $book_id = $issue['book_id'];
            mysqli_query($conn, "UPDATE books SET available = available + 1 WHERE id = $book_id");
            $message = "Book returned successfully!";
        }
    } else {
        $message = "Invalid or already returned book.";
    }
}

$issued = mysqli_query($conn, "
    SELECT issued_books.id, books.book_name, students.student_name
    FROM issued_books
    JOIN books ON issued_books.book_id = books.id
    JOIN students ON issued_books.student_id = students.id
    WHERE issued_books.status = 'Issued'
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Return Books</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="return-page">

<div class="return-container">

    <div class="return-banner"></div>

    <h2>Return a Book</h2>

    <?php if ($message != "") { ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="POST">
        <label>Select Issued Book</label>

        <select name="issue_id" required>
            <option value="">Choose a Book</option>

            <?php while ($row = mysqli_fetch_assoc($issued)) { ?>
                <option value="<?php echo $row['id']; ?>">
                    <?php echo htmlspecialchars($row['book_name'] . " - " . $row['student_name']); ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit" name="return">Return Book</button>
    </form>

    <p><a href="dashboard.php">Back to Dashboard</a></p>

</div>

</body>
</html>
