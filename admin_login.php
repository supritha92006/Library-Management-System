
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="admin-login-page">

<div class="admin-login-container">

    <div class="admin-login-banner"></div>

    <h2>Admin Login</h2>
    <p>Login to manage your library</p>

    <form action="login.php" method="POST">

        <input type="text" name="username"
               placeholder="Enter Username" required>

        <input type="password" name="password"
               placeholder="Enter Password" required>

        <button type="submit">Login</button>

    </form>

    <p><a href="index.php">Back to Home</a></p>

</div>

</body>
</html>
