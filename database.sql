-- Cơ sở dữ liệu Website Bán Giày - NguyenDucHung_DH52300634
CREATE DATABASE IF NOT EXISTS shop_giay CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_giay;

-- Bảng người dùng (Đăng ký / Đăng nhập)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    brand VARCHAR(50) NOT NULL,
    price DECIMAL(12, 0) NOT NULL,
    image VARCHAR(255) NOT NULL,
    description TEXT,
    sizes VARCHAR(100) DEFAULT '38,39,40,41,42,43'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    total_amount DECIMAL(12, 0) NOT NULL,
    status VARCHAR(50) DEFAULT 'Chờ xác nhận',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    size VARCHAR(10) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(12, 0) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO products (name, brand, price, image, description) VALUES
('Nike Air Force 1 Low White', 'Nike', 2650000, 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?auto=format&fit=crop&w=600&q=80', 'Thiết kế cổ điển huyền thoại với chất liệu da cao cấp, đế Air êm ái phù hợp mọi phong cách.'),
('Adidas Ultraboost Light', 'Adidas', 3200000, 'https://images.unsplash.com/photo-1587563871167-1ee9c731aefb?auto=format&fit=crop&w=600&q=80', 'Đệm Boost siêu nhẹ hoàn trả năng lượng tối ưu cho chạy bộ và di chuyển hàng ngày.'),
('Jordan 1 Retro High OG Chicago', 'Jordan', 4850000, 'https://images.unsplash.com/photo-1556906781-9a412961c28c?auto=format&fit=crop&w=600&q=80', 'Phối màu đỏ trắng đen biểu tượng, cổ cao hỗ trợ cổ chân cực tốt.'),
('New Balance 550 White Grey', 'New Balance', 2890000, 'https://images.unsplash.com/photo-1539185441755-769473a23570?auto=format&fit=crop&w=600&q=80', 'Phong cách retro bóng rổ thập niên 80, phối màu trung tính dễ phối đồ.'),
('Puma Suede Classic XXI', 'Puma', 1950000, 'https://images.unsplash.com/photo-1608231387042-66d1773070a5?auto=format&fit=crop&w=600&q=80', 'Chất liệu da lộn mềm mại đặc trưng của Puma, đế cao su bám đường tốt.'),
('Converse Chuck 70 High Top', 'Converse', 1750000, 'https://images.unsplash.com/photo-1607522370275-f14206abe5d3?auto=format&fit=crop&w=600&q=80', 'Vải canvas dày dặn, đế ngà vintage sang trọng và bền bỉ theo thời gian.');
