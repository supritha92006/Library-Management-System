
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db.php';

$query = "SELECT issued_books.id, books.book_name,
          students.student_name, issued_books.issued_date,
          issued_books.return_date, issued_books.status
          FROM issued_books
          JOIN books ON issued_books.book_id = books.id
          JOIN students ON issued_books.student_id = students.id
          WHERE issued_books.status = 'Issued'
          ORDER BY issued_books.id DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Issued Books</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="issued-page">

<div class="issued-container">

    <div class="issued-banner"></div>

    <h2>View Issued Books</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Book Name</th>
            <th>Student Name</th>
            <th>Issued Date</th>
            <th>Expected Return Date</th>
            <th>Status</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['book_name']); ?></td>
            <td><?php echo htmlspecialchars($row['student_name']); ?></td>
            <td><?php echo $row['issued_date']; ?></td>
            <td><?php echo $row['return_date']; ?></td>
            <td><?php echo $row['status']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <p><a href="dashboard.php">Back to Dashboard</a></p>

</div>

</body>
</html>
