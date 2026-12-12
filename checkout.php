<?php
require_once 'includes/header.php';

if (!isset($_SESSION['user'])) {
    echo "<script>alert('Vui lòng đăng nhập để thanh toán!'); window.location.href='login.php?redirect=checkout.php';</script>";
    exit;
}

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    echo "<script>window.location.href='index.php';</script>";
    exit;
}

$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $payment_method = $_POST['payment_method'] ?? 'COD';

    if ($customer_name === '' || $phone === '' || $address === '') {
        $error = 'Vui lòng điền đầy đủ thông tin giao hàng!';
    } else {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, customer_name, phone, address, payment_method, total_amount) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user']['id'], $customer_name, $phone, $address, $payment_method, $total]);
            $order_id = $pdo->lastInsertId();

            $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, size, quantity, price) VALUES (?, ?, ?, ?, ?)");
            foreach ($cart as $item) {
                $stmtItem->execute([$order_id, $item['id'], $item['size'], $item['quantity'], $item['price']]);
            }

            $pdo->commit();
            unset($_SESSION['cart']);
            echo "<script>alert('Đặt hàng thành công! Mã đơn hàng của bạn là #" . $order_id . "'); window.location.href='orders.php';</script>";
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = 'Lỗi thanh toán: ' . $e->getMessage();
        }
    }
}
?>

<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="bi bi-credit-card"></i> Thanh Toán Đơn Hàng</h2>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Thông Tin Người Nhận</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Họ tên người nhận *</label>
                        <input type="text" name="customer_name" class="form-control" required value="<?= htmlspecialchars($_SESSION['user']['fullname']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Số điện thoại liên hệ *</label>
                        <input type="text" name="phone" class="form-control" required value="<?= htmlspecialchars($_SESSION['user']['phone'] ?? '') ?>" placeholder="Nhập số điện thoại">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Địa chỉ giao hàng chi tiết *</label>
                        <textarea name="address" class="form-control" rows="2" required placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành phố"><?= htmlspecialchars($_SESSION['user']['address'] ?? '') ?></textarea>
                    </div>
                    <h5 class="fw-bold mt-4 mb-3">Phương Thức Thanh Toán</h5>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="payment_method" id="cod" value="Thanh toán khi nhận hàng (COD)" checked>
                        <label class="form-check-label fw-semibold" for="cod">
                            <i class="bi bi-cash-coin text-success"></i> Thanh toán tiền mặt khi nhận hàng (COD)
                        </label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="payment_method" id="bank" value="Chuyển khoản ngân hàng (VietQR)">
                        <label class="form-check-label fw-semibold" for="bank">
                            <i class="bi bi-bank text-primary"></i> Chuyển khoản ngân hàng (QR Code)
                        </label>
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="radio" name="payment_method" id="momo" value="Ví điện tử MoMo">
                        <label class="form-check-label fw-semibold" for="momo">
                            <i class="bi bi-wallet2 text-danger"></i> Ví điện tử MoMo
                        </label>
                    </div>
                    <button type="submit" class="btn btn-warning btn-lg w-100 fw-bold">Xác Nhận Đặt Hàng (<?= number_format($total, 0, ',', '.') ?>đ)</button>
                </form>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Tóm Tắt Đơn Hàng</h5>
                <ul class="list-group list-group-flush mb-3">
                    <?php foreach ($cart as $item): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <div>
                                <div class="fw-semibold"><?= htmlspecialchars($item['name']) ?></div>
                                <small class="text-muted">Size: <?= htmlspecialchars($item['size']) ?> | SL: <?= $item['quantity'] ?></small>
                            </div>
                            <span class="fw-bold"><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>đ</span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="d-flex justify-content-between fw-bold fs-5 border-top pt-3">
                    <span>Tổng thanh toán:</span>
                    <span class="text-danger"><?= number_format($total, 0, ',', '.') ?>đ</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
