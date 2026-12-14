<?php
require_once 'config.php';

// Veritabanı henüz içe aktarılmadıysa yedek ürün listesi
$menuItems = [
    ['name' => 'Classic Burger', 'category' => 'burgers', 'description' => 'Juicy beef patty with fresh lettuce and tomato.', 'price' => 350, 'image_path' => 'assets/images/burger.jpg', 'is_popular' => 1, 'is_available' => 1],
    ['name' => 'Cheese Burger', 'category' => 'burgers', 'description' => 'Beef patty topped with melted cheddar cheese.', 'price' => 380, 'image_path' => 'assets/images/cheese_burger.jpg', 'is_popular' => 0, 'is_available' => 1],
    ['name' => 'BBQ Burger', 'category' => 'burgers', 'description' => 'Grilled beef with smoky barbecue sauce.', 'price' => 410, 'image_path' => 'assets/images/bbq_burger.jpg', 'is_popular' => 0, 'is_available' => 1],
    ['name' => 'Chicken Burger', 'category' => 'burgers', 'description' => 'Crispy chicken with fresh lettuce and special sauce.', 'price' => 320, 'image_path' => 'assets/images/chicken_burger.jpg', 'is_popular' => 0, 'is_available' => 1],
    ['name' => 'Pepperoni & Mozzarella Pizza', 'category' => 'pizzas', 'description' => 'Tomato sauce, mozzarella, pepperoni and fresh basil.', 'price' => 450, 'image_path' => 'assets/images/pizza.jpg', 'is_popular' => 1, 'is_available' => 1],
    ['name' => 'Margherita Pizza', 'category' => 'pizzas', 'description' => 'Tomato sauce, mozzarella and fresh basil.', 'price' => 390, 'image_path' => 'assets/images/margherita_pizza.jpg', 'is_popular' => 0, 'is_available' => 1],
    ['name' => 'Four Cheese Pizza', 'category' => 'pizzas', 'description' => 'A delicious combination of four different cheeses.', 'price' => 470, 'image_path' => 'assets/images/four_cheese_pizza.jpg', 'is_popular' => 0, 'is_available' => 1],
    ['name' => 'Mexican Pizza', 'category' => 'pizzas', 'description' => 'Spicy peppers, cheese and special tomato sauce.', 'price' => 460, 'image_path' => 'assets/images/mexican_pizza.jpg', 'is_popular' => 0, 'is_available' => 1],
    ['name' => 'Crispy Fries', 'category' => 'sides', 'description' => 'Golden and crispy freshly fried potatoes.', 'price' => 120, 'image_path' => 'assets/images/fries.jpg', 'is_popular' => 1, 'is_available' => 1],
    ['name' => 'Onion Rings', 'category' => 'sides', 'description' => 'Crunchy golden onion rings.', 'price' => 140, 'image_path' => 'assets/images/onion_rings.jpg', 'is_popular' => 0, 'is_available' => 1],
    ['name' => 'Chicken Wings', 'category' => 'sides', 'description' => 'Grilled chicken wings with a special sauce.', 'price' => 220, 'image_path' => 'assets/images/chicken_wings.jpg', 'is_popular' => 0, 'is_available' => 1],
    ['name' => 'Chicken Nuggets', 'category' => 'sides', 'description' => 'Crispy chicken bites served with dipping sauce.', 'price' => 180, 'image_path' => 'assets/images/chicken_nuggets.jpg', 'is_popular' => 0, 'is_available' => 1],
    ['name' => 'Caesar Salad', 'category' => 'salads', 'description' => 'Fresh lettuce, grilled chicken and Caesar dressing.', 'price' => 260, 'image_path' => 'assets/images/salad.jpg', 'is_popular' => 0, 'is_available' => 1],
    ['name' => 'Greek Salad', 'category' => 'salads', 'description' => 'Fresh vegetables, olives and feta cheese.', 'price' => 230, 'image_path' => 'assets/images/greek_salad.jpg', 'is_popular' => 0, 'is_available' => 1],
    ['name' => 'Chicken Salad', 'category' => 'salads', 'description' => 'Grilled chicken served with fresh garden greens.', 'price' => 270, 'image_path' => 'assets/images/chicken_salad.jpg', 'is_popular' => 0, 'is_available' => 1],
    ['name' => 'Chocolate Brownie', 'category' => 'desserts', 'description' => 'Rich chocolate brownie with a soft center.', 'price' => 160, 'image_path' => 'assets/images/dessert.jpg', 'is_popular' => 0, 'is_available' => 1],
    ['name' => 'Cheesecake', 'category' => 'desserts', 'description' => 'Creamy cheesecake with a sweet topping.', 'price' => 190, 'image_path' => 'assets/images/cheesecake.jpg', 'is_popular' => 0, 'is_available' => 1],
    ['name' => 'Tiramisu', 'category' => 'desserts', 'description' => 'Classic Italian coffee-flavored dessert.', 'price' => 180, 'image_path' => 'assets/images/tiramisu.jpg', 'is_popular' => 0, 'is_available' => 1],
    ['name' => 'Cola', 'category' => 'drinks', 'description' => 'Refreshing chilled cola.', 'price' => 75, 'image_path' => 'assets/images/drinks.jpg', 'is_popular' => 1, 'is_available' => 1],
    ['name' => 'Fresh Lemonade', 'category' => 'drinks', 'description' => 'Freshly prepared homemade lemonade.', 'price' => 95, 'image_path' => 'assets/images/lemonade.jpg', 'is_popular' => 0, 'is_available' => 1],
    ['name' => 'Iced Tea', 'category' => 'drinks', 'description' => 'Cold and refreshing iced tea.', 'price' => 80, 'image_path' => 'assets/images/iced_tea.jpg', 'is_popular' => 0, 'is_available' => 1],
    ['name' => 'Milkshake', 'category' => 'drinks', 'description' => 'Rich and creamy vanilla milkshake.', 'price' => 150, 'image_path' => 'assets/images/milkshake.jpg', 'is_popular' => 0, 'is_available' => 1],
    ['name' => 'Water', 'category' => 'drinks', 'description' => 'Fresh bottled drinking water.', 'price' => 30, 'image_path' => 'assets/images/water.jpg', 'is_popular' => 0, 'is_available' => 1]
];

if ($pdo instanceof PDO) {
    try {
        $stmt = $pdo->query("SELECT name, category, description, price, image_path, is_popular, is_available FROM menu_items ORDER BY id ASC");
        $dbItems = $stmt->fetchAll();
        if (!empty($dbItems)) {
            $menuItems = $dbItems;
        }
    } catch (PDOException $e) {
        // Yedek liste kullanılır
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BITE | Full Menu</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .menu-heading {
            text-align: center;
            padding: 50px 20px 20px;
        }
        .menu-heading h1 {
            color: #ff8c32;
            font-size: 42px;
        }
        .menu-heading p {
            color: #bbb;
        }
        .menu-search-box {
            max-width: 420px;
            margin: 18px auto 0;
            padding: 0 15px;
        }
        .menu-search-box input {
            width: 100%;
            padding: 12px 18px;
            border-radius: 25px;
            border: 1px solid #444;
            background: #1d1d1d;
            color: #fff;
            font-size: 15px;
        }
        .menu-search-box input:focus {
            outline: none;
            border-color: #ff8c32;
        }
        .menu-filters {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin: 22px 0 35px;
            padding: 0 15px;
        }
        .filter-btn {
            background: #292929;
            color: white;
            border: 1px solid #444;
            padding: 11px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 14px;
        }
        .filter-btn:hover,
        .filter-btn.active {
            background: #ff8c32;
            color: #111;
            border-color: #ff8c32;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
            padding: 20px 5% 50px;
        }
        .menu-card {
            background: #202020;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            transition: transform 0.3s;
            overflow: hidden;
        }
        .menu-card:hover {
            transform: translateY(-6px);
        }
        .menu-card img {
            width: 100%;
            height: 170px;
            object-fit: cover;
            border-radius: 9px;
        }
        .menu-card h3 {
            color: white;
            margin: 13px 0 7px;
        }
        .menu-card p {
            color: #bbb;
            font-size: 14px;
            min-height: 35px;
        }
        .menu-price {
            color: #ff8c32 !important;
            font-size: 19px !important;
            font-weight: bold;
        }
        .popular-tag {
            display: inline-block;
            color: #ffb347;
            background: rgba(255, 140, 50, 0.12);
            border: 1px solid rgba(255, 140, 50, 0.35);
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 8px;
        }
        .soldout-tag {
            display: inline-block;
            color: #ff7b89;
            background: rgba(220, 53, 69, 0.16);
            border: 1px solid rgba(220, 53, 69, 0.45);
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 8px;
        }
        .add-btn {
            display: inline-block;
            text-decoration: none;
            background: #ff8c32;
            color: #111;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 8px;
        }
        .add-btn:hover {
            background: #ffa75f;
        }
        .add-btn.disabled {
            background: #444;
            color: #999;
            pointer-events: none;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<main>
    <section class="menu-heading">
        <h1>Explore Our Menu</h1>
        <p>Fresh ingredients. Delicious flavors. Made for you.</p>
        <div class="menu-search-box">
            <input type="text" id="menuSearchInput" placeholder="Search dishes by name or ingredient...">
        </div>
    </section>

    <div class="menu-filters">
        <button class="filter-btn active" data-filter="all">All</button>
        <button class="filter-btn" data-filter="burgers">Burgers</button>
        <button class="filter-btn" data-filter="pizzas">Pizzas</button>
        <button class="filter-btn" data-filter="sides">Sides &amp; Snacks</button>
        <button class="filter-btn" data-filter="salads">Salads</button>
        <button class="filter-btn" data-filter="desserts">Desserts</button>
        <button class="filter-btn" data-filter="drinks">Drinks</button>
    </div>

    <section class="menu-grid">
        <?php foreach ($menuItems as $item): ?>
            <?php $isAvailable = ((int)($item['is_available'] ?? 1) === 1); ?>
            <div class="menu-card"
                 data-category="<?php echo htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8'); ?>"
                 data-search="<?php echo htmlspecialchars(strtolower($item['name'] . ' ' . $item['description']), ENT_QUOTES, 'UTF-8'); ?>">
                <img src="<?php echo htmlspecialchars($item['image_path'], ENT_QUOTES, 'UTF-8'); ?>"
                     alt="<?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>">
                <h3><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></h3>

                <?php if (!empty($item['is_popular'])): ?>
                    <span class="popular-tag">★ Popular</span>
                <?php endif; ?>
                <?php if (!$isAvailable): ?>
                    <span class="soldout-tag">Sold Out</span>
                <?php endif; ?>

                <p><?php echo htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p class="menu-price">₺<?php echo number_format((float)$item['price'], 2, ',', '.'); ?></p>

                <?php if ($isAvailable): ?>
                    <a href="order.php?item=<?php echo urlencode($item['name']); ?>" class="add-btn">Order to Table</a>
                <?php else: ?>
                    <span class="add-btn disabled">Unavailable</span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </section>
</main>

<?php include 'footer.php'; ?>

<script>
    const filterButtons = document.querySelectorAll(".filter-btn");
    const menuCards = document.querySelectorAll(".menu-card");
    const searchInput = document.getElementById("menuSearchInput");
    let activeCategory = "all";

    function applyMenuFilters() {
        const query = searchInput.value.trim().toLowerCase();
        menuCards.forEach(card => {
            const matchesCategory = (activeCategory === "all" || card.dataset.category === activeCategory);
            const matchesSearch = (query === "" || card.dataset.search.includes(query));
            card.style.display = (matchesCategory && matchesSearch) ? "block" : "none";
        });
    }

    filterButtons.forEach(button => {
        button.addEventListener("click", () => {
            activeCategory = button.dataset.filter;
            filterButtons.forEach(btn => btn.classList.remove("active"));
            button.classList.add("active");
            applyMenuFilters();
        });
    });

    searchInput.addEventListener("input", applyMenuFilters);
</script>

</body>
</html>
