
<?php
require_once __DIR__ . '/../config/database.php';

// Get Restaurant ID
if (isset($_GET['restaurant_id'])) {
    $restaurant_id = (int) $_GET['restaurant_id'];
} else {
    die("Restaurant not found.");
}

// Get Restaurant Information
$sql = "SELECT * FROM restaurants
        WHERE restaurant_id = $restaurant_id
        AND status = 'Approved'";

$restaurant_result = mysqli_query($conn, $sql);
$restaurant = mysqli_fetch_assoc($restaurant_result);

if (!$restaurant) {
    die("Restaurant not found.");
}

// Get Food Categories
$category_sql = "SELECT * FROM categories
                 WHERE restaurant_id = $restaurant_id";

$category_result = mysqli_query($conn, $category_sql);

// Get Food Items
$food_sql = "SELECT * FROM food_items
             WHERE restaurant_id = $restaurant_id
             AND availability = 1
             ORDER BY food_id DESC";

$food_result = mysqli_query($conn, $food_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Food Menu - FoodHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/menu.css">
</head>

<body>

<!-- Restaurant Header -->
<section class="menu-header">
    <div class="container">
        <h1><?php echo htmlspecialchars($restaurant['restaurant_name']); ?></h1>

        <p><?php echo htmlspecialchars($restaurant['description']); ?></p>

        <p>
            <?php echo htmlspecialchars($restaurant['address']); ?>
        </p>
    </div>
</section>

<!-- Food Categories -->
<section class="container my-5">

    <h2 class="section-title">Food Categories</h2>

    <div class="category-list">

        <?php while ($category = mysqli_fetch_assoc($category_result)) { ?>

            <span class="category-item">
                <?php echo htmlspecialchars($category['category_name']); ?>
            </span>

        <?php } ?>

    </div>

</section>

<!-- Food Menu -->
<section class="container mb-5">

    <h2 class="section-title">Our Menu</h2>

    <div class="row">

        <?php if (mysqli_num_rows($food_result) > 0) { ?>

            <?php while ($food = mysqli_fetch_assoc($food_result)) { ?>

                <div class="col-md-4 mb-4">

                    <div class="food-card">

                        <?php if (!empty($food['image'])) { ?>

                            <img src="../assets/images/<?php echo htmlspecialchars($food['image']); ?>"
                                 alt="<?php echo htmlspecialchars($food['food_name']); ?>"
                                 class="food-image">

                        <?php } else { ?>

                            <img src="../assets/images/default-food.jpg"
                                 alt="Food Image"
                                 class="food-image">

                        <?php } ?>

                        <div class="food-info">

                            <h5>
                                <?php echo htmlspecialchars($food['food_name']); ?>
                            </h5>

                            <p>
                                <?php echo htmlspecialchars($food['description']); ?>
                            </p>

                            <div class="food-bottom">

                                <h5>
                                    <?php echo number_format($food['price']); ?> MMK
                                </h5>

                                <!-- Add to Cart Form -->
                                <form action="add_to_cart.php" method="POST">

                                    <input type="hidden" name="food_id"
                                           value="<?php echo $food['food_id']; ?>">

                                    <input type="hidden" name="restaurant_id"
                                           value="<?php echo $restaurant_id; ?>">

                                    <input type="hidden" name="quantity" value="1">

                                    <button type="submit" class="btn add-cart-btn">
                                        Add to Cart
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p class="text-center">No Food Items Available.</p>

        <?php } ?>

    </div>

</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
mysqli_close($conn);
?>