<?php
require_once 'includes/header.php';

if (!isset($_SESSION['user'])) {
    echo "<script>window.location.href='login.php';</script>";
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user']['id']]);
$orders = $stmt->fetchAll();
?>

<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="bi bi-receipt"></i> Lịch Sử Đơn Hàng</h2>
    <?php if (empty($orders)): ?>
        <div class="alert alert-info">Bạn chưa có đơn hàng nào. <a href="index.php" class="fw-bold">Mua sắm ngay</a>!</div>
    <?php else: ?>
        <?php foreach ($orders as $o): ?>
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <span><strong>Đơn hàng #<?= $o['id'] ?></strong> - Ngày đặt: <?= date('d/m/Y H:i', strtotime($o['created_at'])) ?></span>
                    <span class="badge bg-warning text-dark"><?= htmlspecialchars($o['status']) ?></span>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>Người nhận:</strong> <?= htmlspecialchars($o['customer_name']) ?> - <?= htmlspecialchars($o['phone']) ?></p>
                    <p class="mb-1"><strong>Địa chỉ:</strong> <?= htmlspecialchars($o['address']) ?></p>
                    <p class="mb-3"><strong>Thanh toán:</strong> <?= htmlspecialchars($o['payment_method']) ?></p>
                    <?php
                    $stmtItems = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                    $stmtItems->execute([$o['id']]);
                    $items = $stmtItems->fetchAll();
                    ?>
                    <ul class="list-group mb-3">
                        <?php foreach ($items as $it): ?>
                            <li class="list-group-item d-flex justify-content-between">
                                <span><?= htmlspecialchars($it['name']) ?> (Size <?= htmlspecialchars($it['size']) ?>) x <?= $it['quantity'] ?></span>
                                <span class="fw-semibold"><?= number_format($it['price'] * $it['quantity'], 0, ',', '.') ?>đ</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="text-end fw-bold fs-5 text-danger">
                        Tổng tiền: <?= number_format($o['total_amount'], 0, ',', '.') ?>đ
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
