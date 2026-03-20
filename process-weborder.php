<?php
header('Content-Type: application/json');

require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit();
}

// Get data
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$service = isset($_POST['service']) ? trim($_POST['service']) : '';
$budget = isset($_POST['budget']) ? trim($_POST['budget']) : '';
$timeline = isset($_POST['timeline']) ? trim($_POST['timeline']) : '';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';
$features = isset($_POST['features']) ? $_POST['features'] : [];
$reference = isset($_POST['reference']) ? trim($_POST['reference']) : '';

// Simple validation
if (empty($name) || empty($email) || empty($service) || empty($description)) {
    echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
    exit();
}

try {
    $pdo = DatabaseConfig::getConnection();
    
    $stmt = $pdo->prepare("
        INSERT INTO orders (name, email, phone, service, budget, timeline, description, features, reference)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    $success = $stmt->execute([
        $name, $email, $phone, $service, $budget, $timeline, $description, 
        json_encode($features), $reference
    ]);

    if ($success) {
        $id = $pdo->lastInsertId();
        echo json_encode(['success' => true, 'message' => 'Order submitted successfully!', 'id' => $id, 'type' => 'order']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Query execution failed.']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
