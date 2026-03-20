<?php
session_start();
require_once '../config/database.php';
require_once 'layout.php';

try {
    $pdo = DatabaseConfig::getConnection();
    
    // Fetch all orders
    $orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();
    
} catch (Exception $e) {
    die("Database access failed: " . $e->getMessage());
}

admin_header("Web Project Orders");
?>

<div class="table-container shadow-sm border-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="h5 mb-0" style="font-weight: 700;">Web Project Orders</h3>
        <span class="badge bg-warning text-dark rounded-pill"><?php echo count($orders); ?> Total Orders</span>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="bg-light bg-opacity-10 text-muted">
                <tr>
                    <th scope="col" style="padding: 15px;">Client Details</th>
                    <th scope="col">Service Type</th>
                    <th scope="col">Budget & Timeline</th>
                    <th scope="col">Project Description</th>
                    <th scope="col">Date Ordered</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $order): ?>
                <tr style="font-size: 0.95rem;">
                    <td style="padding: 15px;">
                        <span class="d-block text-dark fw-bold"><?php echo htmlspecialchars($order['name']); ?></span>
                        <small class="text-muted d-block"><?php echo htmlspecialchars($order['email']); ?></small>
                        <small class="text-muted"><?php echo htmlspecialchars($order['phone']); ?></small>
                    </td>
                    <td>
                        <span class="badge bg-light text-primary border border-primary border-opacity-10 py-2 px-3">
                            <?php echo htmlspecialchars($order['service']); ?>
                        </span>
                    </td>
                    <td>
                        <div class="text-success small fw-bold"><?php echo htmlspecialchars($order['budget']); ?></div>
                        <div class="text-muted small"><?php echo htmlspecialchars($order['timeline']); ?></div>
                    </td>
                    <td>
                        <small class="text-muted" title="<?php echo htmlspecialchars($order['description']); ?>">
                            <?php echo substr(htmlspecialchars($order['description']), 0, 70); ?>...
                        </small>
                    </td>
                    <td><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></td>
                    <td class="text-end">
                        <button type="button" class="btn btn-light btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#orderModal<?php echo $order['id']; ?>">
                            View Details
                        </button>

                        <!-- Order Modal -->
                        <div class="modal fade" id="orderModal<?php echo $order['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                                    <div class="modal-header border-0 bg-light p-4" style="border-radius: 20px 20px 0 0;">
                                        <h5 class="modal-title fw-bold">Order Details from <?php echo htmlspecialchars($order['name']); ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="row g-4">
                                            <div class="col-md-6">
                                                <p class="text-muted small mb-1 uppercase">Client Contact Info</p>
                                                <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($order['name']); ?></h6>
                                                <p class="mb-1"><a href="mailto:<?php echo $order['email']; ?>"><?php echo htmlspecialchars($order['email']); ?></a></p>
                                                <p class="mb-1"><?php echo htmlspecialchars($order['phone']); ?></p>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="text-muted small mb-1">Service Requested</p>
                                                <h6 class="fw-bold mb-3"><?php echo htmlspecialchars($order['service']); ?></h6>
                                                <p class="text-muted small mb-1">Budget - Timeline</p>
                                                <h6 class="fw-bold text-success mb-1"><?php echo htmlspecialchars($order['budget']); ?> - <?php echo htmlspecialchars($order['timeline']); ?></h6>
                                            </div>
                                            <div class="col-12 mt-4">
                                                <p class="text-muted small mb-2">Project Brief & Description</p>
                                                <p class="bg-light p-4 rounded-4" style="font-size: 0.95rem; line-height: 1.7;">
                                                    <?php echo nl2br(htmlspecialchars($order['description'])); ?>
                                                </p>
                                            </div>
                                            <?php if ($order['features']): ?>
                                            <div class="col-12">
                                                <p class="text-muted small mb-2">Requested Features</p>
                                                <div class="d-flex flex-wrap gap-2">
                                                    <?php 
                                                        $features = json_decode($order['features']);
                                                        if ($features && is_array($features)) {
                                                            foreach($features as $feat) {
                                                                echo '<span class="badge bg-primary bg-opacity-10 text-primary py-2 px-3 border border-primary border-opacity-10">'.htmlspecialchars($feat).'</span>';
                                                            }
                                                        }
                                                    ?>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                            <?php if ($order['reference']): ?>
                                            <div class="col-12 mb-3">
                                                <p class="text-muted small mb-1">Reference URL</p>
                                                <a href="<?php echo $order['reference']; ?>" target="_blank" class="text-primary fw-bold"><?php echo htmlspecialchars($order['reference']); ?> <i class="fas fa-external-link-alt ms-1"></i></a>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 p-4 pt-0">
                                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal" style="border-radius: 12px;">Close Details</button>
                                        <a href="mailto:<?php echo $order['email']; ?>?subject=Order Inquiry Response: <?php echo $order['service']; ?>" class="btn btn-primary px-4" style="border-radius: 12px;">Reply to Client</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($orders)): ?>
                <tr>
                    <td colspan="6" class="text-center py-5">No orders yet. Keep pushing!</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php admin_footer(); ?>
