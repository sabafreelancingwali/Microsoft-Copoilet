<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit;
}

include 'db.php';
$user_id = $_SESSION['user_id'];
$conversation_id = $_POST['conversation_id'] ?? null;
$message = $_POST['message'] ?? null;

if (!$conversation_id || !$message) {
    echo json_encode(['success' => false, 'error' => 'Invalid input']);
    exit;
}

// Save user message to database
$stmt = $conn->prepare("INSERT INTO messages (conversation_id, is_user, content) VALUES (?, 1, ?)");
$stmt->bind_param("is", $conversation_id, $message);
if (!$stmt->execute()) {
    echo json_encode(['success' => false, 'error' => 'Failed to save user message']);
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

// Apply task templates for AI
function applyTemplate($message) {
    if (stripos($message, 'summarize') === 0) {
        return "Summarize the following concisely: $message";
    }
    if (stripos($message, 'write an email') === 0) {
        return "Draft a professional email: $message";
    }
    return $message;
}

// Call Puter.js AI API (assumes Puter.js is loaded on client; here we simulate response handling)
$ai_response = null;
try {
    // Since Puter.js is client-side, we can't call it directly in PHP.
    // Instead, assume the client sends the AI response after calling Puter.js, or use a server-side alternative if needed.
    // For simplicity, we'll return the user message and let client handle AI call (as per original chat.php).
    // If a server-side AI API is needed, replace this with an HTTP request to a free API (e.g., Hugging Face).
    $ai_response = $_POST['ai_response'] ?? null; // Expect client to send AI response if already fetched
    if ($ai_response) {
        $stmt = $conn->prepare("INSERT INTO messages (conversation_id, is_user, content) VALUES (?, 0, ?)");
        $stmt->bind_param("is", $conversation_id, $ai_response);
        if (!$stmt->execute()) {
            echo json_encode(['success' => false, 'error' => 'Failed to save AI response']);
            $stmt->close();
            $conn->close();
            exit;
        }
        $stmt->close();
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'AI response failed: ' . $e->getMessage()]);
    $conn->close();
    exit;
}

$conn->close();
echo json_encode(['success' => true, 'message' => $message, 'ai_response' => $ai_response]);
?>