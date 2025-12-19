<?php
include '../Database/db.php';
header('Content-Type: application/json');

session_start();

if (!isset($_SESSION['user_id'])) {
    error_log("Delete skill: User not logged in");
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['skill_id'])) {
    error_log("Delete skill: Invalid request method or missing skill_id");
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$user_id = $_SESSION['user_id'];
$user_skill_id = intval($_POST['skill_id']);

error_log("Delete attempt - User: $user_id, UserSkillID: $user_skill_id");

// 1) Verify the user_skill exists and belongs to user
$stmt = $con->prepare("SELECT us.id, s.name FROM user_skills us 
                      JOIN skills s ON us.skill_id = s.id 
                      WHERE us.id = ? AND us.user_id = ? LIMIT 1");
$stmt->bind_param("ii", $user_skill_id, $user_id);
$stmt->execute();
$res = $stmt->get_result();

if (!$res || $res->num_rows === 0) {
    error_log("Delete skill: Not found or not owned by user");
    echo json_encode(['success' => false, 'message' => 'Skill not found or you do not own it']);
    $stmt->close();
    exit();
}

$row = $res->fetch_assoc();
$skill_name = $row['name'];
$stmt->close();

error_log("Deleting skill: $skill_name");

// 2) Delete the user_skills entry
$stmt2 = $con->prepare("DELETE FROM user_skills WHERE id = ? AND user_id = ?");
$stmt2->bind_param("ii", $user_skill_id, $user_id);

if ($stmt2->execute()) {
    $stmt2->close();
    error_log("Skill deleted successfully from user_skills");
    echo json_encode(['success' => true, 'message' => 'Skill deleted successfully']);
} else {
    error_log("Delete failed: " . $con->error);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $con->error]);
    $stmt2->close();
}

exit();
?>