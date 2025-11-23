<?php
session_start();
    // Example 1: User Login Session (Real-world use case: Simple user authentication)
$message = '';

if (isset($_POST['logout'])) {
    // Destroy session to log out
    session_destroy();
    $message = "You have been logged out.";
} elseif (isset($_POST['username'])) {
    // Log in user by storing username in session
    $_SESSION['username'] = $_POST['username'];
    $message = "Welcome, " . htmlspecialchars($_SESSION['username']) . "! You are now logged in.";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Example 1 - User Login Session</title>
</head>
<body>
    <h1>User Login Session Example</h1>

    <?php if (isset($_SESSION['username'])): ?>
        <p><?php echo $message ?: "Hello, " . htmlspecialchars($_SESSION['username']); ?></p>
        <form method="post">
            <button type="submit" name="logout">Logout</button>
        </form>
    <?php else: ?>
        <form method="post">
            <label for="username">Enter Username:</label>
            <input type="text" id="username" name="username" required>
            <button type="submit">Login</button>
        </form>
        <p><?php echo $message; ?></p>
    <?php endif; ?>

    <h2>Technical Explanation:</h2>
    <p>This example demonstrates a simple user login using PHP sessions.</p>
    <ul>
        <li>The <code>session_start()</code> function initializes the session.</li>
        <li>When the user submits a username, it is stored in the <code>$_SESSION</code> superglobal.</li>
        <li>On subsequent requests, the session data is used to remember the user is logged in.</li>
        <li>Logging out is done by calling <code>session_destroy()</code> which clears session data.</li>
        <li>Sessions work by PHP sending a session cookie (typically called <code>PHPSESSID</code>) to the client to track the session.</li>
    </ul>
</body>
</html>
