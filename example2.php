<?php
session_start();

// Example 2: Shopping Cart Session (Real-world use case: E-commerce cart tracking)

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add item to cart
if (isset($_POST['item'])) {
    $item = $_POST['item'];
    if (!in_array($item, $_SESSION['cart'])) {
        $_SESSION['cart'][] = $item;
    }
}

// Remove item from cart
if (isset($_POST['remove'])) {
    $removeItem = $_POST['remove'];
    $_SESSION['cart'] = array_filter($_SESSION['cart'], function($i) use ($removeItem) {
        return $i !== $removeItem;
    });
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Example 2 - Shopping Cart Session</title>
</head>
<body>
    <h1>Shopping Cart Session Example</h1>

    <form method="post">
        <label>Add item to cart:</label>
        <select name="item">
            <option value="Apple">Apple</option>
            <option value="Banana">Banana</option>
            <option value="Cherry">Cherry</option>
        </select>
        <button type="submit">Add</button>
    </form>

    <h2>Your Cart:</h2>
    <?php if (!empty($_SESSION['cart'])): ?>
        <ul>
            <?php foreach ($_SESSION['cart'] as $cartItem): ?>
                <li>
                    <?php echo htmlspecialchars($cartItem); ?>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="remove" value="<?php echo htmlspecialchars($cartItem); ?>">
                        <button type="submit">Remove</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Your cart is empty.</p>
    <?php endif; ?>

    <h2>Technical Explanation:</h2>
    <p>This example demonstrates using sessions to implement a shopping cart.</p>
    <ul>
        <li>The session stores an array <code>$_SESSION['cart']</code> of items in the cart.</li>
        <li>Adding an item appends it to the session array if not already present.</li>
        <li>Removing items updates the session array to exclude the specified item.</li>
        <li>The session makes the cart data persist across page reloads and different requests.</li>
        <li>This is a common way to manage user carts without requiring login or database until checkout.</li>
    </ul>
</body>
</html>
