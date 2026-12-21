
<?php
require_once __DIR__ . '/../config/database.php';

// Check Customer Login
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$food_id = (int)$_POST['food_id'];
$restaurant_id = (int)$_POST['restaurant_id'];
$quantity = (int)$_POST['quantity'];

if ($food_id <= 0 || $restaurant_id <= 0 || $quantity <= 0) {
    die("Invalid food information.");
}

// Check Food and Restaurant
$sql = "SELECT food_id FROM food_items
        WHERE food_id = ?
        AND restaurant_id = ?
        AND availability = 1";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $food_id, $restaurant_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    die("Food item is not available.");
}

// Check Existing Cart
$sql = "SELECT cart_id, restaurant_id
        FROM carts
        WHERE user_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$cart_result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($cart_result) > 0) {

    $cart = mysqli_fetch_assoc($cart_result);
    $cart_id = $cart['cart_id'];

    // Prevent Different Restaurant Items
    if ($cart['restaurant_id'] != $restaurant_id) {
        echo "<script>
            alert('Your cart already contains items from another restaurant. Please clear your cart first.');
            window.location.href = 'menu.php?restaurant_id=$restaurant_id';
        </script>";
        exit();
    }

} else {

    // Create New Cart
    $sql = "INSERT INTO carts (user_id, restaurant_id)
            VALUES (?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $user_id, $restaurant_id);
    mysqli_stmt_execute($stmt);

    $cart_id = mysqli_insert_id($conn);
}

// Check Existing Food in Cart
$sql = "SELECT cart_item_id, quantity
        FROM cart_items
        WHERE cart_id = ? AND food_id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $cart_id, $food_id);
mysqli_stmt_execute($stmt);
$item_result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($item_result) > 0) {

    $item = mysqli_fetch_assoc($item_result);
    $new_quantity = $item['quantity'] + $quantity;

    $sql = "UPDATE cart_items
            SET quantity = ?
            WHERE cart_item_id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $new_quantity, $item['cart_item_id']);
    mysqli_stmt_execute($stmt);

} else {

    // Add New Food to Cart
    $sql = "INSERT INTO cart_items
            (cart_id, food_id, quantity)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iii", $cart_id, $food_id, $quantity);
    mysqli_stmt_execute($stmt);
}

header("Location: cart.php");
exit();
?>
