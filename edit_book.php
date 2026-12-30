
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db.php';

$id = $_GET['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM books WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$book = mysqli_fetch_assoc($result);

if (!$book) {
    die("Book not found.");
}

if (isset($_POST['update'])) {
    $book_name = $_POST['book_name'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];

    $available = $book['available'] + ($quantity - $book['quantity']);

    if ($available < 0) {
        die("Quantity cannot be less than books already issued.");
    }

    $update = mysqli_prepare($conn,
        "UPDATE books SET book_name=?, author=?, category=?, quantity=?, available=? WHERE id=?");

    mysqli_stmt_bind_param($update, "sssiii",
        $book_name, $author, $category, $quantity, $available, $id);

    if (mysqli_stmt_execute($update)) {
        header("Location: books.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="edit-book-page">

<div class="edit-book-container">

    <div class="edit-book-banner"></div>

    <h2>Edit Book</h2>

    <form method="POST">

        <label>Book Name</label>
        <input type="text" name="book_name"
        value="<?php echo htmlspecialchars($book['book_name']); ?>" required>

        <label>Author</label>
        <input type="text" name="author"
        value="<?php echo htmlspecialchars($book['author']); ?>" required>

        <label>Category</label>
        <input type="text" name="category"
        value="<?php echo htmlspecialchars($book['category']); ?>" required>

        <label>Quantity</label>
        <input type="number" name="quantity"
        value="<?php echo $book['quantity']; ?>" min="0" required>

        <button type="submit" name="update">Update Book</button>

    </form>

    <p><a href="books.php">Back to Manage Books</a></p>

</div>
</body>
</html>
