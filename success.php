<?php
require_once 'config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$type = isset($_GET['type']) ? $_GET['type'] : '';

if (!$id || !$type) {
    header('Location: index.php');
    exit();
}

try {
    $pdo = DatabaseConfig::getConnection();
    
    if ($type === 'contact') {
        $stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch();
        $title = "Message Received";
    } elseif ($type === 'order') {
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$id]);
        $data = $stmt->fetch();
        $title = "Order Received";
    } else {
        header('Location: index.php');
        exit();
    }

    if (!$data) {
        throw new Exception("Data not found in database.");
    }

} catch (Exception $e) {
    die("Error retrieving record: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Success - <?php echo $title; ?></title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/premium.css">
    <style>
        .success-page {
            padding: 150px 0;
            text-align: center;
        }
        .data-card {
            max-width: 600px;
            margin: 40px auto;
            text-align: left;
            padding: 30px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        .data-item {
            margin-bottom: 15px;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }
        .data-item strong {
            display: block;
            color: var(--primary-color);
            font-size: 0.9rem;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
    <section class="success-page">
        <div class="container">
            <h1 class="highlight">Successfully Sent!</h1>
            <p>Your data has been successfully stored in our database.</p>
            
            <div class="data-card">
                <h2><?php echo $title; ?> Details (From Backend)</h2>
                
                <div class="data-item">
                    <strong>Reference ID</strong>
                    #<?php echo $data['id']; ?>
                </div>
                
                <div class="data-item">
                    <strong>Submitted By</strong>
                    <?php echo htmlspecialchars($data['name']); ?> (<?php echo htmlspecialchars($data['email']); ?>)
                </div>

                <?php if ($type === 'contact'): ?>
                    <div class="data-item">
                        <strong>Subject</strong>
                        <?php echo htmlspecialchars($data['subject']); ?>
                    </div>
                    <div class="data-item">
                        <strong>Message</strong>
                        <?php echo nl2br(htmlspecialchars($data['message'])); ?>
                    </div>
                <?php else: ?>
                    <div class="data-item">
                        <strong>Service Ordered</strong>
                        <?php echo htmlspecialchars($data['service']); ?>
                    </div>
                    <div class="data-item">
                        <strong>Budget & Timeline</strong>
                        <?php echo htmlspecialchars($data['budget']); ?> / <?php echo htmlspecialchars($data['timeline']); ?>
                    </div>
                    <div class="data-item">
                        <strong>Project Description</strong>
                        <?php echo nl2br(htmlspecialchars($data['description'])); ?>
                    </div>
                <?php endif; ?>

                <div class="data-item">
                    <strong>Stored At</strong>
                    <?php echo $data['created_at']; ?>
                </div>
            </div>

            <a href="index.php" class="btn btn-primary">Back to Home</a>
        </div>
    </section>
</body>
</html>
