<?php 

	include_once '../Database/db.php';


	session_start();
	
	if (isset($_SESSION['check_login'])) {
		header('location:../index.php');
		exit;
	}

	// Only run login logic if form is submitted
	if (isset($_POST['login'])) {
        
		// Get user input
		$email = $_POST['email'];
		$password = $_POST['password'];

		// Check if user exists with that email/username and password
		$sql = "SELECT * FROM users WHERE email = '$email' AND pwd = '$password' AND status = 'active'";
		$result = mysqli_query($con, $sql);

		if (mysqli_num_rows($result) == 1) {
			$row = mysqli_fetch_assoc($result);

			// Set session
			$_SESSION['check_login'] = 1;
			$_SESSION['user_id'] = $row['id'];
			$_SESSION['username'] = $row['name'];
            $_SESSION['user_image'] = $row['image'];
			// $_SESSION['email'] = $row['email'];

			header('Location:../index.php');
			exit;
		} else {
			echo "<script>alert('Invalid username or password');</script>";
		}
	}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SkillSwap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h1 class="h3 fw-bold text-primary">
                                <i class="fas fa-exchange-alt me-2"></i>SkillSwap
                            </h1>
                            <p class="text-muted">Welcome back!</p>
                        </div>

                        <form method="POST">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="remember">
                                <label class="form-check-label" for="remember">Remember me</label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mb-3" name="login">
                                Login
                            </button>
                        </form>

                        <!-- <div class="text-center">
                            <a href="#" class="text-muted small">Forgot password?</a>
                        </div> -->

                        <hr class="my-4">

                        <div class="text-center">
                            <p class="text-muted small">Don't have an account?</p>
                            <a href="register.php" class="btn btn-outline-primary w-100">
                                <i class="fas fa-user-plus me-2"></i>Create Account
                            </a>
                        </div>
                </div>

                <div class="text-center mt-3">
                    <a href="../index.php" class="text-decoration-none">
                        <i class="fas fa-arrow-left me-1"></i> Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/auth.js"></script>
</body>
</html>