
<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Management Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="dashboard-header">
    <h1>📚 My Library Management System</h1>
    <p>Your Digital Library, Managed Easily</p>
</header>

<div class="welcome-banner">
    <h2>Welcome, Admin!</h2>
    <p>Manage your library easily and efficiently.</p>
</div>

<div class="dashboard-container">

    <!-- ROW 1 -->
    <div class="dashboard-row">

        <a href="books.php" class="dashboard-card pink">
            <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=500" alt="Books">
            <h2>Manage Books</h2>
            <p>Add, edit and manage all library books.</p>
        </a>

        <a href="students.php" class="dashboard-card mint">
            <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=500" alt="Students">
            <h2>Manage Students</h2>
            <p>Add and manage student details.</p>
        </a>

    </div>

    <!-- ROW 2 -->
    <div class="dashboard-row">

        <a href="issue_book.php" class="dashboard-card peach">
            <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=500" alt="Issue Books">
            <h2>Issue Books</h2>
            <p>Issue books to registered students.</p>
        </a>

        <a href="return_books.php" class="dashboard-card blue">
            <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=500" alt="Return Books">
            <h2>Return Books</h2>
            <p>Record and manage returned books.</p>
        </a>

    </div>

    <!-- ROW 3 -->
    <div class="dashboard-row">

        <a href="view_issued_books.php" class="dashboard-card lavender">
            <img src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?w=500" alt="Issued Books">
            <h2>View Issued Books</h2>
            <p>View all issued book records.</p>
        </a>

        <a href="view_returned_books.php" class="dashboard-card yellow">
            <img src="https://images.unsplash.com/photo-1519682337058-a94d519337bc?w=500" alt="Returned Books">
            <h2>View Returned Books</h2>
            <p>View all returned book records.</p>
        </a>

    </div>

    <!-- ROW 4 -->
    <div class="dashboard-row">

        <a href="search_books.php" class="dashboard-card purple">
            <img src="https://images.unsplash.com/photo-1506880018603-83d5b814b5a6?w=500" alt="Search Books">
            <h2>Search Books</h2>
            <p>Find books easily by title, author or category.</p>
        </a>

        <a href="logout.php" class="dashboard-card grey">
            <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?w=500" alt="Library">
            <h2>Logout</h2>
            <p>Securely exit your admin account.</p>
        </a>

    </div>

</div>

<div class="quote-section">
    <h2>"There is no friend as loyal as a book."</h2>
    <p>— Ernest Hemingway</p>
</div>

<footer>
    <p>Library Management System | Admin Dashboard</p>
</footer>

</body>
</html>
