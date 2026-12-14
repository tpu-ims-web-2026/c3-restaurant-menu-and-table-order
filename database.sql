CREATE DATABASE IF NOT EXISTS bite_restaurant CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bite_restaurant;

-- 1. Kullanıcılar Tablosu (Admin ve Müşteriler)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Menü Ürünleri Tablosu (C3 İmza Özelliği: is_available stok/durum kontrolü)
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(50) NOT NULL,
    description VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_popular TINYINT(1) NOT NULL DEFAULT 0,
    is_available TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Masaya Siparişler Tablosu (İlişkili Tablo: menu_items ve users ile bağlantılı)
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_number INT NOT NULL,
    menu_item_id INT NOT NULL,
    user_id INT NULL,
    quantity INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    customer_note VARCHAR(255) DEFAULT NULL,
    status ENUM('Pending', 'Preparing', 'Served', 'Paid') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_order_menu_item FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE CASCADE,
    CONSTRAINT fk_order_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Varsayılan Admin Hesabı (E-posta: admin@bite.com | Şifre: Admin123!)
INSERT INTO users (full_name, email, password_hash, role) VALUES
('BITE Admin', 'admin@bite.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Menüdeki 23 Ürünün Başlangıç Verileri
INSERT INTO menu_items (name, category, description, price, image_path, is_popular, is_available) VALUES
('Classic Burger', 'burgers', 'Juicy beef patty with fresh lettuce and tomato.', 350.00, 'assets/images/burger.jpg', 1, 1),
('Cheese Burger', 'burgers', 'Beef patty topped with melted cheddar cheese.', 380.00, 'assets/images/cheese_burger.jpg', 0, 1),
('BBQ Burger', 'burgers', 'Grilled beef with smoky barbecue sauce.', 410.00, 'assets/images/bbq_burger.jpg', 0, 1),
('Chicken Burger', 'burgers', 'Crispy chicken with fresh lettuce and special sauce.', 320.00, 'assets/images/chicken_burger.jpg', 0, 1),
('Pepperoni & Mozzarella Pizza', 'pizzas', 'Tomato sauce, mozzarella, pepperoni and fresh basil.', 450.00, 'assets/images/pizza.jpg', 1, 1),
('Margherita Pizza', 'pizzas', 'Tomato sauce, mozzarella and fresh basil.', 390.00, 'assets/images/margherita_pizza.jpg', 0, 1),
('Four Cheese Pizza', 'pizzas', 'A delicious combination of four different cheeses.', 470.00, 'assets/images/four_cheese_pizza.jpg', 0, 1),
('Mexican Pizza', 'pizzas', 'Spicy peppers, cheese and special tomato sauce.', 460.00, 'assets/images/mexican_pizza.jpg', 0, 1),
('Crispy Fries', 'sides', 'Golden and crispy freshly fried potatoes.', 120.00, 'assets/images/fries.jpg', 1, 1),
('Onion Rings', 'sides', 'Crunchy golden onion rings.', 140.00, 'assets/images/onion_rings.jpg', 0, 1),
('Chicken Wings', 'sides', 'Grilled chicken wings with a special sauce.', 220.00, 'assets/images/chicken_wings.jpg', 0, 1),
('Chicken Nuggets', 'sides', 'Crispy chicken bites served with dipping sauce.', 180.00, 'assets/images/chicken_nuggets.jpg', 0, 1),
('Caesar Salad', 'salads', 'Fresh lettuce, grilled chicken and Caesar dressing.', 260.00, 'assets/images/salad.jpg', 0, 1),
('Greek Salad', 'salads', 'Fresh vegetables, olives and feta cheese.', 230.00, 'assets/images/greek_salad.jpg', 0, 1),
('Chicken Salad', 'salads', 'Grilled chicken served with fresh garden greens.', 270.00, 'assets/images/chicken_salad.jpg', 0, 1),
('Chocolate Brownie', 'desserts', 'Rich chocolate brownie with a soft center.', 160.00, 'assets/images/dessert.jpg', 0, 1),
('Cheesecake', 'desserts', 'Creamy cheesecake with a sweet topping.', 190.00, 'assets/images/cheesecake.jpg', 0, 1),
('Tiramisu', 'desserts', 'Classic Italian coffee-flavored dessert.', 180.00, 'assets/images/tiramisu.jpg', 0, 1),
('Cola', 'drinks', 'Refreshing chilled cola.', 75.00, 'assets/images/drinks.jpg', 1, 1),
('Fresh Lemonade', 'drinks', 'Freshly prepared homemade lemonade.', 95.00, 'assets/images/lemonade.jpg', 0, 1),
('Iced Tea', 'drinks', 'Cold and refreshing iced tea.', 80.00, 'assets/images/iced_tea.jpg', 0, 1),
('Milkshake', 'drinks', 'Rich and creamy vanilla milkshake.', 150.00, 'assets/images/milkshake.jpg', 0, 1),
('Water', 'drinks', 'Fresh bottled drinking water.', 30.00, 'assets/images/water.jpg', 0, 1);
