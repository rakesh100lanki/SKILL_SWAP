<?php 

	include_once '../Database/db.php';
	session_start();

	if(isset($_SESSION['admin_id']))
	{
		header('location:dashboard.php');
	}
	if (isset($_POST['login'])) {
		$email = $_POST['username'];
		$password = $_POST['password'];

		$login_query = "select * from admin where email = '$email' and pwd = '$password'";
		$data = mysqli_query($con,$login_query);
		$cnt = mysqli_num_rows($data);
        if($cnt==1)
		{
			$row = mysqli_fetch_assoc($data);
			$_SESSION['admin_id'] = $row['admin_id'];
			header('location:dashboard.php');
		}else
		{
			echo "<script>alert('Plzzz Check Your Email and Password')</script>";
		}
	}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - Skill Swap</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .captcha-box { 
            background: #f3f4f6; 
            border: 1px solid #d1d5db; 
            padding: 10px; 
            text-align: center; 
            font-family: monospace; 
            font-size: 18px; 
            letter-spacing: 3px;
            user-select: none;
            border-radius: 0.5rem;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl p-8 w-full max-w-md">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-purple-100 rounded-full mb-4">
                <i class="fas fa-shield-alt text-purple-600 text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Admin Portal</h1>
            <p class="text-gray-600">Sign in to manage your skill swap platform</p>
        </div>

        <form method="POST" class="space-y-6">
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                <div class="relative">
                    <i class="fas fa-user absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" id="username" name="username" required
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                           placeholder="Enter your username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                </div>
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                <div class="relative">
                    <i class="fas fa-lock absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="password" id="password" name="password" required
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                           placeholder="Enter your password">
                </div>
            </div>

            <!-- <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Security Check</label>
                <div class="flex items-center space-x-4">
                    <div class="captcha-box flex-1">
                        
                    </div>
                    <button type="button" onclick="location.reload()" class="text-purple-600 hover:text-purple-800 transition-colors">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
                <input type="text" name="captcha" required
                       class="w-full mt-2 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                       placeholder="Enter captcha code" maxlength="5">
            </div> -->

            <button type="submit" class="w-full bg-purple-600 text-white py-3 px-4 rounded-lg font-medium hover:bg-purple-700 focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition-all" name="login">
                <i class="fas fa-sign-in-alt mr-2"></i>
                Sign In
            </button>
        </form> 
    </div>
</body>
</html>