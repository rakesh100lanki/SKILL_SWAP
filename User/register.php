<?php 

	include_once '../Database/db.php';
	session_start();

	if(isset($_POST['register'])){
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $full_name = $first_name . ' ' . $last_name;

		$email=$_POST['email'];
		$password=$_POST['pwd'];
		$location=$_POST['location'];
		$Bio=$_POST['bio'];
		$skill=$_POST['skills'];
		$Interest=$_POST['interests'];
        $confirm_pwd = $_POST['confirm_pwd'];
        $image=$_FILES['image']['name'];

        if($image=="")
		{
				$image=$s_row['image'];

		}else{
				$path="images/profiles/".$image;
				move_uploaded_file($_FILES['image']['tmp_name'],$path);
		}

		$_SESSION['name']=$first_name;
		$_SESSION['email']=$email;
		$_SESSION['pwd']=$password;
		$_SESSION['location']=$location;
		$_SESSION['bio']=$Bio;
		$_SESSION['skill']=$skill;
		$_SESSION['interest']=$Interest;

        if ($password !== $confirm_pwd) {
            echo "<script>alert('Passwords do not match. Please try again.');</script>";
            exit();
        }


		$insert_query="INSERT INTO `users` (`name`,`email`,`pwd`,`bio`,`location`,`skills`,`interest`,`image`)VALUES('$full_name','$email','$password','$Bio','$location','$skill','$Interest','$image')";

        if ($insert_query_run = mysqli_query($con, $insert_query)) {
        $user_id = mysqli_insert_id($con);
        
    // After user created successfully
        $user_id = mysqli_insert_id($con);

        // ✅ Check if user added any offered skill
        if (!empty($skill)) {
            // Check in skills table
            $skill_check = mysqli_query($con, "SELECT id FROM skills WHERE name = '$skill'");
            if (mysqli_num_rows($skill_check) > 0) {
                $skill_row = mysqli_fetch_assoc($skill_check);
                $skill_id = $skill_row['id'];
            } else {
                mysqli_query($con, "INSERT INTO skills (name, created_at, updated_at) VALUES ('$skill', NOW(), NOW())");
                $skill_id = mysqli_insert_id($con);
            }

            // Insert into user_skills (offered)
            mysqli_query($con, "
                INSERT INTO user_skills (user_id, skill_id, skill_type) 
                VALUES ('$user_id', '$skill_id', 'offered')
            ");
        } else {
            // 🚀 No skill entered → Beginner → Give Welcome Bonus
            $welcome_tokens = 10;

            // Insert into tokens_balance
            mysqli_query($con, "INSERT INTO tokens (user_id, balance, updated_at) VALUES ('$user_id', $welcome_tokens, NOW())");

            // Insert into token_transactions
            mysqli_query($con, "
                INSERT INTO token_transactions (user_id, type, amount, description, transaction_date) 
                VALUES ('$user_id', 'credit', $welcome_tokens, 'Welcome Bonus - Beginner User', NOW())
            ");
        }

        // ✅ Check if skill exists in skills table
        $skill_check = mysqli_query($con, "SELECT id FROM skills WHERE name = '$skill'");
        if (mysqli_num_rows($skill_check) > 0) {
            $skill_row = mysqli_fetch_assoc($skill_check);
            $skill_id = $skill_row['id'];
        } else {
            mysqli_query($con, "INSERT INTO skills (name, created_at, updated_at) VALUES ('$skill', NOW(), NOW())");
            $skill_id = mysqli_insert_id($con);
        }

        // ✅ Insert into user_skills
        mysqli_query($con, "
            INSERT INTO user_skills (user_id, skill_id, skill_type) 
            VALUES ('$user_id', '$skill_id', 'offered')
        ");

        header('location: ../index.php');
        exit();
    } else {
        die("❌ User insert failed: " . mysqli_error($con));
    }
    }



 ?>
<!-- 
<form method="post">

	<table>
 			
 			<tr>
 				<td>Name=</td>
 				<td><input type="text" name="name"></td>
 			</tr>
 			<tr>
 				<td>Email=</td>
 				<td><input type="email" name="email"></td>
 			</tr>
 			<tr>
 				<td>Password=</td>
 				<td><input type="password" name="pwd"></td>
 			</tr>
 			<tr>
 				<td></td>
 				<td><input type="submit" name="register" value="register">

 			<a href="index.php">Login?</a>

 				</td>
 			</tr>
 		</table>
</form> -->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Our Skill Swap Community</title>
    <style>
        /* Profile Picture Styles */
.profile-pic-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
    margin-top: 10px;
}

.profile-pic-preview {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--primary-color);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

.profile-pic-input {
    border: 1px solid var(--primary-color) !important;
    border-radius: 25px !important;
    padding: 10px 15px !important;
    cursor: pointer;
}

:root {
    --primary-color: #4a6fa5;
    --secondary-color: #ff7e5f;
    --dark-color: #2c3e50;
    --light-color: #f8f9fa;
            --success-color: #28a745;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: var(--light-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: var(--dark-color);
            background-image: linear-gradient(135deg, #f5f7fa 0%, #e4e8eb 100%);
        }
        
        .register-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            padding: 40px;
            margin: 20px;
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .register-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 10px;
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .register-header p {
            color: #7f8c8d;
            font-size: 15px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
            color: var(--dark-color);
        }
        
        .form-group input, 
        .form-group select, 
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .form-group input:focus, 
        .form-group select:focus, 
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(74, 111, 165, 0.1);
        }
        
        .form-row {
            display: flex;
            gap: 15px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        .skills-section {
            margin-top: 25px;
        }
        
        .skills-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }
        
        .skill-tag {
            background-color: #e1f0ff;
            color: var(--primary-color);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            display: flex;
            align-items: center;
        }
        
        .skill-tag button {
            background: none;
            border: none;
            color: var(--primary-color);
            margin-left: 5px;
            cursor: pointer;
            font-size: 12px;
        }
        
        .register-button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 15px;
        }
        
        .register-button:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .login-link {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
        }
        
        .login-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }
        
        .terms {
            font-size: 12px;
            color: #7f8c8d;
            margin-top: 20px;
            text-align: center;
        }
        
        .terms a {
            color: var(--primary-color);
            text-decoration: none;
        }
        
        @media (max-width: 600px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .register-container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <h1>Join Our Skill Swap Community</h1>
            <p>Connect with others and exchange your skills</p>
        </div>

        <form action="register.php" method="POST" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">First Name</label>
                    <input type="text" id="first_name" name="first_name" placeholder="Enter your first name" required>
                </div>
                
                <div class="form-group">
                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name" name="last_name" placeholder="Enter your last name" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="pwd" placeholder="Create a password" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_pwd" placeholder="Confirm your password" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="location">Location (City)</label>
                <input type="text" id="location" name="location" placeholder="Where are you based?" required>
            </div>
            
            <div class="form-group">
                <label for="bio">Short Bio</label>
                <textarea id="bio" name="bio" rows="3" placeholder="Tell us about yourself and your interests"></textarea>
            </div>
            
            <div class="skills-section">
                <div class="form-group">
                    <label for="skills">Your Skills (Separate with commas)</label>
                    <input type="text" id="skills" name="skills" placeholder="e.g. Web Design, Photography, Cooking, Spanish">
                </div>
                
                <div id="skills-tags" class="skills-tags">
                    <!-- Skill tags will appear here -->
                </div>
            </div>
            
            <div class="form-group">
                <label for="interests">Skills You Want to Learn</label>
                <input type="text" id="interests" name="interests" placeholder="What would you like to learn from others?">
            </div>
            <div class="form-group">
                <label for="profile_pic">Profile Picture</label>
                <div class="profile-pic-container">
                    <img id="profile-pic-preview" src="https://via.placeholder.com/100" alt="Add Profile Picture" class="profile-pic-preview">
                    <input type="file" id="profile_pic" name="image" accept="image/*" class="profile-pic-input">
                </div>
            </div>
            
            <button type="submit" class="register-button" name="register">Join the Community</button>
            
            <!-- <div class="terms">
                By registering, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
            </div> -->
            
            <div class="login-link">
                Already a member? <a href="login.html">Log in</a>
            </div>
        </form>
    </div>

    <script>
        // Simple skill tags functionality
        document.getElementById('skills').addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ',') {
                e.preventDefault();
                addSkillTag(this.value.trim());
                this.value = '';
            }
        });
        
        function addSkillTag(skill) {
            if (!skill) return;
            
            const tagsContainer = document.getElementById('skills-tags');
            const tag = document.createElement('div');
            tag.className = 'skill-tag';
            tag.innerHTML = `
                ${skill.replace(',', '')}
                <button type="button">&times;</button>
            `;
            
            tag.querySelector('button').addEventListener('click', function() {
                tag.remove();
            });
            
            tagsContainer.appendChild(tag);
        }
        // Profile picture preview functionality
document.getElementById('profile_pic').addEventListener('change', function(e) {
    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('profile-pic-preview').src = e.target.result;
    }
    reader.readAsDataURL(this.files[0]);
});
    </script>
</body>
</html>