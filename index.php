
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FoodHub - Order Your Favorite Food</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- font-awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg bg-white sticky-top shadow-sm">
    <div class="container">

        
<a class="navbar-brand" href="index.php">
    <img src="assets/images/foodhub_logo.png"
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
                    <a class="nav-link active" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="customer/restaurants.php">Restaurants</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#popular">Popular</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#about">About Us</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#contact">Contact</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="customer/cart.php">Cart</a>
                </li>

            </ul>

            <div class="nav-buttons">
                <a href="auth/login.php"
                    class="btn btn-outline-dark me-2">Login</a>

                <a href="auth/register.php"
                    class="btn btn-orange">Sign Up</a>
            </div>

        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">

            <!-- LEFT CONTENT -->
            <div class="col-lg-6 hero-content">
                <span class="hero-subtitle">
                    FAST & EASY FOOD DELIVERY
                </span>

                <h1>
                    Delicious Food,<br>
                    Delivered <span>To Your Door.</span>
                </h1>

                <p>
                    Discover the best restaurants around you.
                    Order your favorite meals and enjoy fresh
                    food delivered right to your doorstep.
                </p>

                <a href="customer/restaurants.php"
                   class="btn hero-btn">
                    Order Now <i class="fas fa-arrow-right"></i>
                </a>

                <div class="hero-features">
                    <span>🍴 Fresh Food</span>
                    <span>🛵 Fast Delivery</span>
                    <span>🛡 Best Restaurants</span>
                </div>
            </div>

            <!-- RIGHT IMAGE SLIDESHOW -->
            <div class="col-lg-6">
                <div id="heroCarousel"
                     class="carousel slide hero-slider"
                     data-bs-ride="carousel"
                     data-bs-interval="3500">

                    <div class="carousel-inner">

                        <div class="carousel-item active">
                            <img src="assets/images/hero-1.jpg"
                                 alt="Delicious Pizza">
                        </div>

                        <div class="carousel-item">
                            <img src="assets/images/hero-2.jpg"
                                 alt="Delicious Burger">
                        </div>

                        <div class="carousel-item">
                            <img src="assets/images/hero-3.jpg"
                                 alt="Delicious Food">
                        </div>

                    </div>

                    <!-- PREVIOUS BUTTON -->
                    <button class="carousel-control-prev"
                            type="button"
                            data-bs-target="#heroCarousel"
                            data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>

                    <!-- NEXT BUTTON -->
                    <button class="carousel-control-next"
                            type="button"
                            data-bs-target="#heroCarousel"
                            data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>

                    <!-- SLIDE INDICATORS -->
                    <div class="carousel-indicators">
                        <button type="button"
                                data-bs-target="#heroCarousel"
                                data-bs-slide-to="0"
                                class="active"></button>

                        <button type="button"
                                data-bs-target="#heroCarousel"
                                data-bs-slide-to="1"></button>

                        <button type="button"
                                data-bs-target="#heroCarousel"
                                data-bs-slide-to="2"></button>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="categories-section">
    <div class="container">

        <div class="section-heading">
            <span>EXPLORE FOOD</span>
            <h2>Popular Categories</h2>
            <p>Choose your favorite food category.</p>
        </div>

        <div class="row g-4">

            <div class="col-6 col-md-3">
                <div class="category-card">
                    <img src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd" alt="Burger">
                    <h5>Burgers</h5>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="category-card">
                    <img src="https://images.unsplash.com/photo-1513104890138-7c749659a591" alt="Pizza">
                    <h5>Pizza</h5>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="category-card">
                    <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c" alt="Healthy Food">
                    <h5>Healthy Food</h5>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="category-card">
                    <img src="https://images.unsplash.com/photo-1551024506-0bccd828d307" alt="Desserts">
                    <h5>Desserts</h5>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- About Section -->
<section class="about-section" id="about">
    <div class="container text-center">
        <span>WHY FOODHUB?</span>
        <h2>Everything You Need in One Place</h2>
        <p>
            Explore multiple restaurants, choose delicious meals,
            and get your food delivered directly to your home.
        </p>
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
<script src="assets/js/script.js"></script>

</body>
</html>