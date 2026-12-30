
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

include "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $book_name = $_POST['book_name'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $quantity = (int) $_POST['quantity'];

    $sql = "INSERT INTO books
            (book_name, author, category, quantity, available)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "sssii",
        $book_name, $author, $category,
        $quantity, $quantity
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Book added successfully!";
    } else {
        $message = "Error adding book.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Books - Library Management</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="inner-page">

<div class="page-container">

    <div class="library-banner">

    <img src="https://namirade.fr/images/wp-633-1920.jpg"
         alt="Beautiful library interior">

    <div class="banner-text">
        <h1>Welcome to Our Library</h1>
        <p>Manage your books and explore the world of reading.</p>
    </div>

</div>

    <?php if ($message != "") { ?>
        <p class="success-message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <div class="form-card">

        <h2>Add New Book</h2>

        <form method="POST">

            <label>Book Name</label>
            <input type="text" name="book_name" placeholder="Enter book name" required>

            <label>Author</label>
            <input type="text" name="author" placeholder="Enter author name" required>

            <label>Category</label>
            <input type="text" name="category" placeholder="Enter book category" required>

            <label>Quantity</label>
            <input type="number" name="quantity" min="1" placeholder="Enter quantity" required>

            <button type="submit" class="main-button">Add Book</button>

        </form>

    </div>

    <div class="table-card">

        <h2>Available Books</h2>

        <div class="table-container">

            <table class="data-table">

                <tr>
                    <th>ID</th>
                    <th>Book Name</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Available</th>
                    <th>Action</th>
                </tr>

                <?php
                $result = mysqli_query($conn, "SELECT * FROM books");

                while ($row = mysqli_fetch_assoc($result)) {
                ?>

                <tr>
                    <td><?php echo $row['id']; ?></td>

                    <td><?php echo htmlspecialchars($row['book_name']); ?></td>

                    <td><?php echo htmlspecialchars($row['author']); ?></td>

                    <td><?php echo htmlspecialchars($row['category']); ?></td>

                    <td><?php echo $row['quantity']; ?></td>

                    <td><?php echo $row['available']; ?></td>

                    <td>
                        <a class="edit-button"
                           href="edit_book.php?id=<?php echo $row['id']; ?>">
                           Edit
                        </a>

                        <a class="delete-button"
                           href="delete_book.php?id=<?php echo $row['id']; ?>"
                           onclick="return confirm('Are you sure you want to delete this book?');">
                           Delete
                        </a>
                    </td>
                </tr>

                <?php } ?>

            </table>

        </div>

    </div>

    <div class="back-link">
        <a href="dashboard.php">Back to Dashboard</a>
    </div>

</div>

</body>
</html>
