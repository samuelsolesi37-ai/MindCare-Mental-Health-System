<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) { exit(json_encode(["status" => "error"])); }

$user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

// 1. SAVE MESSAGE
if ($action == 'save') {
    $sender = $_POST['sender']; // 'user' or 'bot'
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    $sql = "INSERT INTO chat_logs (user_id, sender, message) VALUES ('$user_id', '$sender', '$message')";
    if(mysqli_query($conn, $sql)) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error"]);
    }
}

// 2. FETCH HISTORY (Load on startup)
if ($action == 'fetch') {
    $sql = "SELECT sender, message, created_at FROM chat_logs WHERE user_id='$user_id' ORDER BY created_at ASC";
    $result = mysqli_query($conn, $sql);
    
    $history = [];
    while($row = mysqli_fetch_assoc($result)) {
        $history[] = $row;
    }
    echo json_encode($history);
}
?>