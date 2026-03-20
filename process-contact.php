<?php
header('Content-Type: application/json');

// Include necessary files
require_once 'config/models/Contact.php';

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit();
}

// Get and sanitize form data
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Simple validation
if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
    exit();
}

try {
    // Save to database using the model
    $id = Contact::save($name, $email, $subject, $message);
    
    if ($id) {
        echo json_encode(['success' => true, 'message' => 'Message sent successfully!', 'id' => $id, 'type' => 'contact']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to save message to database. Check database table exists!']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
