
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

include 'db.php';

$result = null;

if (isset($_GET['search'])) {
    $keyword = "%" . $_GET['search'] . "%";

    $stmt = mysqli_prepare($conn, 
        "SELECT * FROM books 
         WHERE book_name LIKE ? 
         OR author LIKE ? 
         OR category LIKE ?");

    mysqli_stmt_bind_param($stmt, "sss", $keyword, $keyword, $keyword);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Books</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="search-page">

<div class="search-container">

    <div class="search-banner"></div>

    <h2>Search Books</h2>

    <form method="GET">
        <input type="text" name="search"
               placeholder="Search by book name, author or category"
               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
               required>

        <button type="submit">Search</button>
    </form>

    <?php if ($result !== null) { ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Book Name</th>
            <th>Author</th>
            <th>Category</th>
            <th>Quantity</th>
            <th>Available</th>
        </tr>

        <?php if (mysqli_num_rows($result) > 0) { ?>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['book_name']); ?></td>
                <td><?php echo htmlspecialchars($row['author']); ?></td>
                <td><?php echo htmlspecialchars($row['category']); ?></td>
                <td><?php echo $row['quantity']; ?></td>
                <td><?php echo $row['available']; ?></td>
            </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="6">No books found.</td>
            </tr>
        <?php } ?>
    </table>

    <?php } ?>

    <p><a href="dashboard.php">Back to Dashboard</a></p>

</div>
</body>
</html>
