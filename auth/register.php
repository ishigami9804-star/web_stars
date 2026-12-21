
<?php
require_once __DIR__ . '/../config/database.php';

$error = "";

if (isset($_POST['register'])) {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];

    if (strlen($password) < 6) {

        $error = "Password must be at least 6 characters.";

    } else {

        // Check existing email
        $check_sql = "SELECT user_id FROM users WHERE email = ?";

        $check_stmt = mysqli_prepare($conn, $check_sql);

        mysqli_stmt_bind_param($check_stmt, "s", $email);

        mysqli_stmt_execute($check_stmt);

        $check_result = mysqli_stmt_get_result($check_stmt);

        if (mysqli_num_rows($check_result) > 0) {

            $error = "Email already exists.";

        } else {

            // Hash Password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert New Customer
            $sql = "INSERT INTO users
                    (full_name, email, phone, password, role)
                    VALUES (?, ?, ?, ?, 'customer')";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $full_name,
                $email,
                $phone,
                $hashed_password
            );

            if (mysqli_stmt_execute($stmt)) {

                header("Location: login.php");
                exit();

            } else {

                $error = "Registration failed. Please try again.";

            }

            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($check_stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - FoodHub</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Common CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">

    <!-- Register CSS -->
    <link rel="stylesheet" href="../assets/css/register.css">

</head>

<body>

<div class="register-page">

    <div class="register-card">

        <div class="register-header">

            <h2>Create Account</h2>

            <p>Join FoodHub and enjoy delicious food.</p>

        </div>

        <?php if ($error != "") { ?>

            <div class="alert alert-danger">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php } ?>

        <form method="POST" action="">

            <div class="mb-3">

                <label class="form-label">Full Name</label>

                <input
                    type="text"
                    name="full_name"
                    class="form-control"
                    placeholder="Enter your full name"
                    value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label">Email Address</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter your email"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label">Phone Number</label>

                <input
                    type="text"
                    name="phone"
                    class="form-control"
                    placeholder="Enter your phone number"
                    value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                    required
                >

            </div>

            <div class="mb-4">

                <label class="form-label">Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter your password"
                    minlength="6"
                    required
                >

            </div>

            <button
                type="submit"
                name="register"
                class="register-btn">

                Create Account

            </button>

        </form>

        <div class="register-footer">

            Already have an account?

            <a href="login.php">Login</a>

        </div>

        <div class="back-home">

            <a href="../index.php">← Back to Home</a>

        </div>

    </div>

</div>

</body>
</html>
