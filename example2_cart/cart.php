<?php
session_start();

if (isset($_POST['item'])) {
    $item = $_POST['item'];
    $_SESSION['cart'][] = $item;
}

if (isset($_POST['clear'])) {
    unset($_SESSION['cart']);
}
?>
<form method="POST">
    <label>Add Item:</label>
    <input type="text" name="item">
    <button type="submit">Add</button>
</form>
<form method="POST">
    <button name="clear">Clear Cart</button>
</form>
<h3>Your Cart:</h3>
<ul>
<?php
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $c) {
        echo "<li>$c</li>";
    }
} else {
    echo "<li>Cart is empty</li>";
}
?>
</ul>
