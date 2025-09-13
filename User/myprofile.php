<?php
session_start();
include_once '../Database/db.php';

// ✅ Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ✅ Fetch current user details
$user_query = mysqli_query($con, "SELECT * FROM users WHERE id = '$user_id' LIMIT 1");
$user = mysqli_fetch_assoc($user_query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillSwap - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="css/dashboard.css" rel="stylesheet">
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include 'includes/sidebar.php'; ?>
        
        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navigation -->
            <?php include 'includes/header.php'; ?>

            <!-- Profile -->
            <section id="profile">
                <h2 class="mb-4">My Profile</h2>

                <form action="profile_update.php" class="row g-3" method="POST" enctype="multipart/form-data">
                    <div class="col-md-4 text-center">
                        <?php
                        $profile_image = !empty($user['image']) ? "images/profiles/" . $user['image'] : "images/profiles/default-user.png";
                        ?>
                        <img src="<?php echo $profile_image; ?>" 
                             alt="Profile Picture" 
                             class="rounded-circle mb-3" 
                             id="profileImagePreview" 
                             width="150" height="150" style="object-fit: cover;">

                        <input accept="image/*" class="form-control" id="profileImage" name="profileImage" type="file">
                    </div>

                    <div class="col-md-8">
                        <div class="mb-3">
                            <label class="form-label" for="fullName">Full Name</label>
                            <input class="form-control" id="fullName" name="fullName" type="text"
                                   value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="email">Email address</label>
                            <input class="form-control" id="email" name="email" type="email"
                                   value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="bio">Bio</label>
                            <textarea class="form-control" id="bio" name="bio" rows="4"><?php echo htmlspecialchars($user['bio']); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="skills">Skills</label>
                            <input class="form-control" id="skills" name="skills" type="text"
                                   value="<?php echo htmlspecialchars($user['skills']); ?>">
                        </div>

                        <button class="btn btn-primary" type="submit">Update Profile</button>
                    </div>
                </form>
            </section>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
    <script>
        // Preview selected profile image
        document.getElementById('profileImage').addEventListener('change', function(event) {
            const [file] = event.target.files;
            if (file) {
                document.getElementById('profileImagePreview').src = URL.createObjectURL(file);
            }
        });
    </script>