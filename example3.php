<?php
session_start();

// Example 3: Multi-page Form Wizard Session
// Real-world use case: Collect user data over multiple pages and persist state

if (!isset($_SESSION['form_data'])) {
    $_SESSION['form_data'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Store posted data into session
    foreach ($_POST as $key => $value) {
        $_SESSION['form_data'][$key] = htmlspecialchars($value);
    }

    // Navigate to next step or show completion
    if (isset($_POST['step']) && $_POST['step'] == '1') {
        header("Location: ?step=2");
        exit;
    } elseif (isset($_POST['step']) && $_POST['step'] == '2') {
        $completed = true;
    }
}

$step = isset($_GET['step']) ? intval($_GET['step']) : 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Example 3 - Multi-page Form Wizard Session</title>
</head>
<body>
    <h1>Multi-page Form Wizard Session Example</h1>

    <?php if (isset($completed) && $completed): ?>
        <h2>Form Complete</h2>
        <p>Thank you for your submission. Here is your data:</p>
        <ul>
            <?php foreach ($_SESSION['form_data'] as $key => $value): ?>
                <li><strong><?php echo htmlspecialchars($key); ?>:</strong> <?php echo htmlspecialchars($value); ?></li>
            <?php endforeach; ?>
        </ul>
        <?php session_destroy(); ?>
    <?php else: ?>
        <form method="post">
            <?php if ($step === 1): ?>
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required><br>
                <input type="hidden" name="step" value="1">
                <button type="submit">Next</button>
            <?php elseif ($step === 2): ?>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required><br>
                <input type="hidden" name="step" value="2">
                <button type="submit">Finish</button>
            <?php endif; ?>
        </form>
    <?php endif; ?>

    <h2>Technical Explanation:</h2>
    <p>This example demonstrates state persistence across multiple pages using PHP sessions.</p>
    <ul>
        <li>Session data <code>$_SESSION['form_data']</code> accumulates form input from each step.</li>
        <li>Upon each submission, data is stored in the session, allowing multi-step forms without losing data.</li>
        <li>After the final step, all stored data is displayed and the session destroyed to clear state.</li>
        <li>This pattern is useful for multi-page wizards where submitting a single large form is impractical.</li>
        <li>Sessions enable temporary storage of data on the server linked via session ID passed through cookies.</li>
    </ul>
</body>
</html>
