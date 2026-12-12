<?php
require_once 'includes/header.php';

if (isset($_GET['remove'])) {
    $key = $_GET['remove'];
    unset($_SESSION['cart'][$key]);
    echo "<script>window.location.href='cart.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $key => $qty) {
        $qty = (int)$qty;
        if ($qty <= 0) {
            unset($_SESSION['cart'][$key]);
        } elseif (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['quantity'] = $qty;
        }
    }
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="bi bi-cart3"></i> Giỏ Hàng Của Bạn</h2>
    <?php if (empty($cart)): ?>
        <div class="card border-0 shadow-sm p-5 text-center rounded-4">
            <p class="fs-5 text-muted mb-3">Giỏ hàng của bạn đang trống!</p>
            <div><a href="index.php" class="btn btn-warning fw-bold px-4">Tiếp tục mua sắm</a></div>
        </div>
    <?php else: ?>
        <form method="POST">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Size</th>
                                <th>Đơn giá</th>
                                <th style="width: 120px;">Số lượng</th>
                                <th>Thành tiền</th>
                                <th>Xóa</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart as $key => $item): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="<?= htmlspecialchars($item['image']) ?>" width="65" height="65" class="rounded object-fit-cover">
                                            <span class="fw-bold"><?= htmlspecialchars($item['name']) ?></span>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-secondary">Size <?= htmlspecialchars($item['size']) ?></span></td>
                                    <td><?= number_format($item['price'], 0, ',', '.') ?>đ</td>
                                    <td>
                                        <input type="number" name="quantities[<?= htmlspecialchars($key) ?>]" value="<?= $item['quantity'] ?>" min="1" max="20" class="form-control form-control-sm">
                                    </td>
                                    <td class="fw-bold text-danger"><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>đ</td>
                                    <td>
                                        <a href="cart.php?remove=<?= urlencode($key) ?>" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <a href="index.php" class="btn btn-outline-dark"><i class="bi bi-arrow-left"></i> Mua thêm giày</a>
                    <button type="submit" name="update_cart" class="btn btn-secondary">Cập nhật số lượng</button>
                </div>
                <div class="text-end">
                    <h4 class="fw-bold mb-2">Tổng cộng: <span class="text-danger"><?= number_format($total, 0, ',', '.') ?>đ</span></h4>
                    <a href="checkout.php" class="btn btn-warning btn-lg fw-bold px-5">Tiến Hành Thanh Toán <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
