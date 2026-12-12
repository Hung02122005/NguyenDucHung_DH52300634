<?php
require_once 'includes/header.php';

// Xử lý thêm vào giỏ hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = (int)$_POST['product_id'];
    $size = $_POST['size'] ?? '40';
    $quantity = max(1, (int)($_POST['quantity'] ?? 1));

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    if ($product) {
        $key = $product_id . '_' . $size;
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        if (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$key] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'size' => $size,
                'quantity' => $quantity
            ];
        }
        echo "<script>window.location.href='cart.php';</script>";
        exit;
    }
}

$brand = $_GET['brand'] ?? '';
$search = trim($_GET['search'] ?? '');

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];
if ($brand !== '') {
    $sql .= " AND brand = ?";
    $params[] = $brand;
}
if ($search !== '') {
    $sql .= " AND name LIKE ?";
    $params[] = "%$search%";
}
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<section class="hero-banner mb-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge bg-warning text-dark mb-2 px-3 py-2 fw-bold">BỘ SƯU TẬP MỚI 2026</span>
                <h1 class="display-4 fw-bold mb-3">Bứt Phá Phong Cách Cùng Những Đôi Giày Đỉnh Cao</h1>
                <p class="lead text-light opacity-75 mb-4">Cam kết chính hãng 100%, miễn phí vận chuyển toàn quốc và đổi size linh hoạt trong 7 ngày.</p>
                <a href="#products" class="btn btn-warning btn-lg fw-bold px-4">Mua Sắm Ngay</a>
            </div>
            <div class="col-lg-5 text-center mt-4 mt-lg-0">
                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=700&q=80" class="img-fluid rounded-4 shadow-lg" alt="Sneaker Banner">
            </div>
        </div>
    </div>
</section>

<div class="container" id="products">
    <div class="row mb-4 g-3 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-0">Danh Sách Sản Phẩm</h2>
        </div>
        <div class="col-md-6">
            <form method="GET" class="d-flex gap-2">
                <select name="brand" class="form-select w-auto" onchange="this.form.submit()">
                    <option value="">Tất cả thương hiệu</option>
                    <?php foreach (['Nike', 'Adidas', 'Jordan', 'New Balance', 'Puma', 'Converse'] as $b): ?>
                        <option value="<?= $b ?>" <?= $brand === $b ? 'selected' : '' ?>><?= $b ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="search" class="form-control" placeholder="Tìm tên giày..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-dark">Tìm</button>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <?php if (empty($products)): ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted fs-5">Không tìm thấy mẫu giày nào phù hợp.</p>
            </div>
        <?php endif; ?>
        <?php foreach ($products as $p): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card product-card h-100 shadow-sm">
                    <img src="<?= htmlspecialchars($p['image']) ?>" class="card-img-top product-img" alt="<?= htmlspecialchars($p['name']) ?>">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge bg-secondary"><?= htmlspecialchars($p['brand']) ?></span>
                            <span class="text-danger fw-bold fs-5"><?= number_format($p['price'], 0, ',', '.') ?>đ</span>
                        </div>
                        <h5 class="card-title fw-bold mt-1"><?= htmlspecialchars($p['name']) ?></h5>
                        <p class="card-text text-muted small flex-grow-1"><?= htmlspecialchars($p['description']) ?></p>
                        <form method="POST" class="mt-3">
                            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <label class="form-label small mb-1">Chọn Size:</label>
                                    <select name="size" class="form-select form-select-sm">
                                        <?php foreach (explode(',', $p['sizes']) as $sz): ?>
                                            <option value="<?= trim($sz) ?>">Size <?= trim($sz) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small mb-1">Số lượng:</label>
                                    <input type="number" name="quantity" value="1" min="1" max="10" class="form-control form-control-sm">
                                </div>
                            </div>
                            <button type="submit" name="add_to_cart" class="btn btn-dark w-100 fw-semibold">
                                <i class="bi bi-bag-plus"></i> Thêm vào giỏ hàng
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
