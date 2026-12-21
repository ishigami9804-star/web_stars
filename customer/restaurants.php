
<?php
require_once __DIR__ . '/../config/database.php';

$sql = "SELECT * FROM restaurants
        WHERE status = 'Approved'
        ORDER BY restaurant_id DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Restaurants - FoodHub</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">

    <link rel="stylesheet" href="../assets/css/restaurant.css">
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg bg-white sticky-top shadow-sm">
    <div class="container">

        <a class="navbar-brand" href="../index.php">
    <img src="../assets/images/foodhub_logo.png"
         alt="FoodHub Logo"
         class="logo">
</a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="../index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="restaurants.php">Restaurants</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="../index.php#popular">Popular</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="../index.php#about">About Us</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="../index.php#contact">Contact</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="cart.php">Cart</a>
                </li>
            </ul>

            <div class="nav-buttons">
                <a href="../auth/login.php"
                   class="btn btn-outline-dark me-2">Login</a>

                <a href="../auth/register.php"
                   class="btn btn-orange">Sign Up</a>
            </div>

        </div>
    </div>
</nav>

<!-- Restaurant Header -->
<section class="restaurant-header">
    <div class="container">
        <span>DISCOVER FOODHUB</span>
        <h1>Explore Our Restaurants</h1>
        <p>
            Discover amazing restaurants and enjoy
            delicious meals delivered to your doorstep.
        </p>
    </div>
</section>

<!-- Restaurant List -->
<section class="restaurant-section">
    <div class="container">

        <div class="restaurant-title">
            <div>
                <h2>All Restaurants</h2>
                <p>Choose your favorite restaurant.</p>
            </div>
        </div>

        <div class="row g-4">

            <?php if (mysqli_num_rows($result) > 0) { ?>

                <?php while ($restaurant = mysqli_fetch_assoc($result)) { ?>

                    <div class="col-lg-4 col-md-6">

                        <div class="restaurant-card">

                            <img
                                src="<?php echo !empty($restaurant['image']) ? '../assets/images/' . htmlspecialchars($restaurant['image']) : '../assets/images/default-restaurant.jpg'; ?>"
                                alt="Restaurant Image"
                                class="restaurant-image">

                            <div class="restaurant-info">

                                <h4>
                                    <?php echo htmlspecialchars($restaurant['restaurant_name']); ?>
                                </h4>

                                <p class="restaurant-description">
                                    <?php echo htmlspecialchars($restaurant['description'] ?? ''); ?>
                                </p>

                                <p class="restaurant-address">
                                    <span>Location:</span>
                                    <?php echo htmlspecialchars($restaurant['address']); ?>
                                </p>

                                <a href="menu.php?restaurant_id=<?php echo (int)$restaurant['restaurant_id']; ?>"
                                   class="btn btn-orange w-100">
                                    View Menu
                                </a>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <div class="col-12 text-center">
                    <div class="empty-restaurants">
                        <h4>No Restaurants Available Yet</h4>
                        <p>Please check back later.</p>
                    </div>
                </div>

            <?php } ?>

        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container text-center">
        <h3>FoodHub</h3>
        <p>Your Favorite Food, Just a Click Away.</p>
        <p class="copyright">
            &copy; 2026 FoodHub. All Rights Reserved.
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php mysqli_close($conn); ?>
