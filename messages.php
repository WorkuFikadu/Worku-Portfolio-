<?php
session_start();
require_once '../config/database.php';
require_once 'layout.php';

try {
    $pdo = DatabaseConfig::getConnection();
    
    // Mark as read if ID provided
    if (isset($_GET['mark_read'])) {
        $stmt = $pdo->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?");
        $stmt->execute([$_GET['mark_read']]);
    }
    
    // Fetch all messages
    $messages = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll();
    
} catch (Exception $e) {
    die("Database access failed: " . $e->getMessage());
}

admin_header("Contact Inquiries");
?>

<div class="table-container shadow-sm border-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="h5 mb-0" style="font-weight: 700;">Customer Inquiries</h3>
        <span class="badge bg-primary rounded-pill"><?php echo count($messages); ?> Total</span>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="bg-light bg-opacity-10 text-muted">
                <tr>
                    <th scope="col" style="padding: 15px;">Sender Details</th>
                    <th scope="col">Subject</th>
                    <th scope="col">Message Content</th>
                    <th scope="col">Date Received</th>
                    <th scope="col">Status</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($messages as $msg): ?>
                <tr class="<?php echo (!$msg['is_read']) ? 'fw-bold' : ''; ?>" style="font-size: 0.95rem;">
                    <td style="padding: 15px;">
                        <span class="d-block text-dark"><?php echo htmlspecialchars($msg['name']); ?></span>
                        <small class="text-muted"><?php echo htmlspecialchars($msg['email']); ?></small>
                    </td>
                    <td><?php echo htmlspecialchars($msg['subject']); ?></td>
                    <td>
                        <small class="text-muted" title="<?php echo htmlspecialchars($msg['message']); ?>">
                            <?php echo substr(htmlspecialchars($msg['message']), 0, 80); ?>...
                        </small>
                    </td>
                    <td><?php echo date('M d, Y H:i', strtotime($msg['created_at'])); ?></td>
                    <td>
                        <span class="badge badge-status <?php echo ($msg['is_read']) ? 'bg-secondary bg-opacity-10 text-secondary' : 'bg-primary bg-opacity-10 text-primary'; ?>">
                            <?php echo ($msg['is_read']) ? 'Read' : 'New'; ?>
                        </span>
                    </td>
                    <td class="text-end">
                        <div class="btn-group">
                            <button type="button" class="btn btn-light btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#msgModal<?php echo $msg['id']; ?>">
                                View
                            </button>
                            <?php if (!$msg['is_read']): ?>
                            <a href="messages.php?mark_read=<?php echo $msg['id']; ?>" class="btn btn-primary btn-sm rounded-pill px-3 ms-2">Mark Read</a>
                            <?php endif; ?>
                        </div>

                        <!-- Message Modal -->
                        <div class="modal fade" id="msgModal<?php echo $msg['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                                    <div class="modal-header border-0 bg-light p-4" style="border-radius: 20px 20px 0 0;">
                                        <h5 class="modal-title fw-bold">Message from <?php echo htmlspecialchars($msg['name']); ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <p class="text-muted small mb-1">Subject</p>
                                        <h6 class="fw-bold mb-4"><?php echo htmlspecialchars($msg['subject']); ?></h6>
                                        <p class="text-muted small mb-1">Inquiry Details</p>
                                        <p class="bg-light p-3 rounded-4" style="font-size: 0.95rem; line-height: 1.6;">
                                            <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
                                        </p>
                                        <p class="text-muted small mb-0 mt-4">Contact Sender:</p>
                                        <a href="mailto:<?php echo $msg['email']; ?>" class="fw-bold text-primary"><?php echo $msg['email']; ?></a>
                                    </div>
                                    <div class="modal-footer border-0 p-4 pt-0">
                                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal" style="border-radius: 12px;">Close</button>
                                        <?php if (!$msg['is_read']): ?>
                                        <a href="messages.php?mark_read=<?php echo $msg['id']; ?>" class="btn btn-primary px-4" style="border-radius: 12px;">Mark as Read</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($messages)): ?>
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="text-muted">No messages found.</div>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php admin_footer(); ?>
