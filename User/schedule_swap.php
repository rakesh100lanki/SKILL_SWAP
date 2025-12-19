<?php
session_start();
include '../Database/db.php';

if (!isset($_SESSION['user_id'])) {
    die(json_encode(['success' => false, 'message' => 'Not logged in']));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accept'])) {
    $request_id = intval($_POST['request_id']);
    $user_id = $_SESSION['user_id'];
    
    // Get request details
    $stmt = $con->prepare("SELECT sender_id, receiver_id FROM requests WHERE id = ? AND receiver_id = ? AND status = 'pending'");
    $stmt->bind_param("ii", $request_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        die(json_encode(['success' => false, 'message' => 'Invalid request']));
    }
    
    $request = $result->fetch_assoc();
    $sender_id = $request['sender_id'];
    $receiver_id = $request['receiver_id'];
    $stmt->close();
    
    // 🚫 Prevent self-chatting
    if ($sender_id == $receiver_id) {
        die(json_encode(['success' => false, 'message' => 'Cannot create chat with yourself']));
    }
    
    $scheduled_date = $_POST['scheduled_date'] ?? '';
    $meeting_link = $_POST['meeting_link'] ?? '';
    
    // Calculate min and max user IDs
    $min_user_id = min($sender_id, $receiver_id);
    $max_user_id = max($sender_id, $receiver_id);
    
    // Start transaction for data consistency
    $con->begin_transaction();
    
    try {
        // Check for existing active conversation
        $check_stmt = $con->prepare("
            SELECT id FROM conversations 
            WHERE min_user_id = ? AND max_user_id = ? AND status = 'active'
        ");
        $check_stmt->bind_param("ii", $min_user_id, $max_user_id);
        $check_stmt->execute();
        $existing_conv = $check_stmt->get_result();
        $check_stmt->close();
        
        if ($existing_conv->num_rows > 0) {
            // Use existing conversation
            $conv = $existing_conv->fetch_assoc();
            $conversation_id = $conv['id'];
            $is_new_conversation = false;
        } else {
            // Create new conversation
            $insert_stmt = $con->prepare("
                INSERT INTO conversations (request_id, user1_id, user2_id, min_user_id, max_user_id) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $insert_stmt->bind_param("iiiii", $request_id, $sender_id, $receiver_id, $min_user_id, $max_user_id);
            
            if (!$insert_stmt->execute()) {
                throw new Exception("Failed to create conversation: " . $insert_stmt->error);
            }
            
            $conversation_id = $con->insert_id;
            $is_new_conversation = true;
            $insert_stmt->close();
        }
        
        // Update request
        $update_stmt = $con->prepare("
            UPDATE requests 
            SET status = 'active', conversation_id = ?, scheduled_date = ?, meeting_link = ? 
            WHERE id = ?
        ");
        $update_stmt->bind_param("issi", $conversation_id, $scheduled_date, $meeting_link, $request_id);
        
        if (!$update_stmt->execute()) {
            throw new Exception("Failed to update request: " . $update_stmt->error);
        }
        $update_stmt->close();
        
        // Send welcome message for new conversations
        if ($is_new_conversation) {
            $welcome_msg = "Hello! I've accepted your skill swap request. Let's coordinate our session!";
            $message_stmt = $con->prepare("
                INSERT INTO messages (conversation_id, sender_id, receiver_id, message) 
                VALUES (?, ?, ?, ?)
            ");
            $message_stmt->bind_param("iiis", $conversation_id, $user_id, $sender_id, $welcome_msg);
            
            if (!$message_stmt->execute()) {
                // Log but don't fail the whole process
                error_log("Failed to send welcome message: " . $message_stmt->error);
            }
            $message_stmt->close();
        }
        
        // Commit transaction
        $con->commit();
        
        header("Location: dashboard.php?tab=active&chat=started");
        exit;
        
    } catch (Exception $e) {
        // Rollback on error
        $con->rollback();
        error_log("Schedule swap error: " . $e->getMessage());
        die("Error: " . $e->getMessage());
    }
    
} elseif (isset($_POST['reject'])) {
    // Handle rejection
    $request_id = intval($_POST['request_id']);
    $user_id = $_SESSION['user_id'];
    
    $stmt = $con->prepare("UPDATE requests SET status = 'rejected' WHERE id = ? AND receiver_id = ?");
    $stmt->bind_param("ii", $request_id, $user_id);
    
    if ($stmt->execute()) {
        header("Location: dashboard.php?tab=received");
        exit;
    } else {
        die("Failed to reject request");
    }
    $stmt->close();
}
?>