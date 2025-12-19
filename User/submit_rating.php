<?php
include_once '../Database/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $request_id = $_POST['request_id'];
    $rated_user_id = $_POST['rated_user_id'];
    $rater_id = $_SESSION['user_id'];
    $rating = $_POST['rating'];
    $feedback = isset($_POST['feedback']) ? trim($_POST['feedback']) : '';

    // prevent double rating
    $check = mysqli_query($con, "SELECT id FROM ratings WHERE request_id='$request_id' AND rater_id='$rater_id'");
    if (mysqli_num_rows($check) == 0) {
        mysqli_query($con, "INSERT INTO ratings (request_id, rater_id, rated_user_id, rating, feedback) 
                            VALUES ('$request_id', '$rater_id', '$rated_user_id', '$rating', '$feedback')");
    }

    header("Location: dashboard.php");
    exit();
}
?>
