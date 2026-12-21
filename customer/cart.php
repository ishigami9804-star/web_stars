
<?php
require_once __DIR__ . '/../config/database.php';

// Check Customer Login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = "";

// Get Customer Cart
$cart_sql = "SELECT * FROM carts WHERE user_id = ?";
$cart_stmt = mysqli_prepare($conn, $cart_sql);

mysqli_stmt_bind_param($cart_stmt, "i", $user_id);
mysqli_stmt_execute($cart_stmt);

$cart_result = mysqli_stmt_get_result($cart_stmt);
$cart = mysqli_fetch_assoc($cart_result);

mysqli_stmt_close($cart_stmt);

// Handle Cart Actions
if ($_SERVER["REQUEST_METHOD"] == "POST" && $cart) {

    $cart_id = $cart['cart_id'];

    // Update Quantity
    if (isset($_POST['update'])) {

        $cart_item_id = (int)$_POST['cart_item_id'];
        $quantity = (int)$_POST['quantity'];

        if ($quantity > 0) {

            $update_sql = "UPDATE cart_items
                           SET quantity = ?
                           WHERE cart_item_id = ? AND cart_id = ?";

            $stmt = mysqli_prepare($conn, $update_sql);

            mysqli_stmt_bind_param(
                $stmt,
                "iii",
                $quantity,
                $cart_item_id,
                $cart_id
            );

            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

        }

        header("Location: cart.php");
        exit();
    }

    // Remove Item
    if (isset($_POST['remove'])) {

        $cart_item_id = (int)$_POST['cart_item_id'];

        $delete_sql = "DELETE FROM cart_items
                       WHERE cart_item_id = ? AND cart_id = ?";

        $stmt = mysqli_prepare($conn, $delete_sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $cart_item_id,
            $cart_id
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        header("Location: cart.php");
        exit();
    }
}

// Get Cart Items
$items = [];
$subtotal = 0;

if ($cart) {

    $cart_id = $cart['cart_id'];

    $items_sql = "SELECT
                    cart_items.cart_item_id,
                    cart_items.quantity,
                    food_items.food_id,
                    food_items.food_name,
                    food_items.price,
                    food_items.image
                  FROM cart_items
                  INNER JOIN food_items
                  ON cart_items.food_id = food_items.food_id
                  WHERE cart_items.cart_id = ?";

    $items_stmt = mysqli_prepare($conn, $items_sql);

    mysqli_stmt_bind_param($items_stmt, "i", $cart_id);
    mysqli_stmt_execute($items_stmt);

    $items_result = mysqli_stmt_get_result($items_stmt);

    while ($row = mysqli_fetch_assoc($items_result)) {

        $row['item_total'] = $row['price'] * $row['quantity'];

        $subtotal += $row['item_total'];

        $items[] = $row;
    }

    mysqli_stmt_close($items_stmt);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shopping Cart | FoodHub</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Common CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">

    <!-- Cart CSS -->
    <link rel="stylesheet" href="../assets/css/cart.css">

</head>

<body>

<div class="cart-page">

    <div class="container">

        <div class="cart-header">
            <h2>My Shopping Cart</h2>
            <p>Review your selected food items.</p>
        </div>

        <?php if (empty($items)) { ?>

            <div class="empty-cart">

                <h4>Your Cart is Empty</h4>

                <p>You haven't added any food items yet.</p>

                <a href="restaurants.php" class="continue-btn">
                    Browse Restaurants
                </a>

            </div>

        <?php } else { ?>

            <div class="row g-4">

                <!-- Cart Items -->
                <div class="col-lg-8">

                    <div class="cart-items">

                        <?php foreach ($items as $item) { ?>

                            <div class="cart-item">

                                <img
                                    src="../assets/images/<?php echo htmlspecialchars($item['image'] ?: 'default-food.jpg'); ?>"
                                    alt="<?php echo htmlspecialchars($item['food_name']); ?>"
                                    class="cart-food-image"
                                >

                                <div class="cart-food-info">

                                    <h5>
                                        <?php echo htmlspecialchars($item['food_name']); ?>
                                    </h5>

                                    <p class="food-price">
                                        MMK <?php echo number_format($item['price']); ?>
                                    </p>

                                    <div class="cart-actions">

                                        <form method="POST" class="quantity-form">

                                            <input
                                                type="number"
                                                name="quantity"
                                                value="<?php echo $item['quantity']; ?>"
                                                min="1"
                                                class="quantity-input"
                                                required
                                            >

                                            <input
                                                type="hidden"
                                                name="cart_item_id"
                                                value="<?php echo $item['cart_item_id']; ?>"
                                            >

                                            <button
                                                type="submit"
                                                name="update"
                                                class="update-btn"
                                            >
                                                Update
                                            </button>

                                        </form>

                                        <form method="POST">

                                            <input
                                                type="hidden"
                                                name="cart_item_id"
                                                value="<?php echo $item['cart_item_id']; ?>"
                                            >

                                            <button
                                                type="submit"
                                                name="remove"
                                                class="remove-btn"
                                            >
                                                Remove
                                            </button>

                                        </form>

                                    </div>

                                </div>

                                <div class="cart-item-total">

                                    MMK <?php echo number_format($item['item_total']); ?>

                                </div>

                            </div>

                        <?php } ?>

                    </div>

                    <a href="restaurants.php" class="continue-shopping">
                        ← Continue Shopping
                    </a>

                </div>

                <!-- Order Summary -->
                <div class="col-lg-4">

                    <div class="cart-summary">

                        <h4>Order Summary</h4>

                        <div class="summary-row">

                            <span>Subtotal</span>

                            <span>
                                MMK <?php echo number_format($subtotal); ?>
                            </span>

                        </div>

                        <div class="summary-row total-row">

                            <strong>Total</strong>

                            <strong>
                                MMK <?php echo number_format($subtotal); ?>
                            </strong>

                        </div>

                        <p class="summary-note">
                            Delivery fee will be calculated at checkout.
                        </p>

                        <button class="checkout-btn" disabled>
                            Proceed to Checkout
                        </button>

                    </div>

                </div>

            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>
