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
            padding: 50px 20px 25px;
        }

        .menu-heading h1 {
            color: #ff8c32;
            font-size: 42px;
        }

        .menu-heading p {
            color: #bbb;
        }

        .menu-filters {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin: 25px 0 35px;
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
            padding: 20px 5%;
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

        @media (max-width: 600px) {
            .menu-heading h1 {
                font-size: 32px;
            }

            .menu-grid {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<header>
    <div class="logo">BITE.</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="order.php">Table Order</a>
        <a href="contact.php">Contact</a>
        <a href="login.php">Login</a>
    </nav>
</header>

<main>

    <section class="menu-heading">
        <h1>Explore Our Menu</h1>
        <p>Fresh ingredients. Delicious flavors. Made for you.</p>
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

        <!-- BURGERS -->

        <div class="menu-card" data-category="burgers">
            <img src="assets/images/burger.jpg" alt="Classic Burger">
            <h3>Classic Burger</h3>
            <span class="popular-tag">★ Popular</span>
            <p>Juicy beef patty with fresh lettuce and tomato.</p>
            <p class="menu-price">₺350,00</p>
            <a href="order.php?item=Classic+Burger" class="add-btn">Order to Table</a>
        </div>

        <div class="menu-card" data-category="burgers">
            <img src="assets/images/burger.jpg" alt="Cheese Burger">
            <h3>Cheese Burger</h3>
            <p>Beef patty topped with melted cheddar cheese.</p>
            <p class="menu-price">₺380,00</p>
            <a href="order.php?item=Cheese+Burger" class="add-btn">Order to Table</a>
        </div>

        <div class="menu-card" data-category="burgers">
            <img src="assets/images/burger.jpg" alt="BBQ Burger">
            <h3>BBQ Burger</h3>
            <p>Grilled beef with smoky barbecue sauce.</p>
            <p class="menu-price">₺410,00</p>
            <a href="order.php?item=BBQ+Burger" class="add-btn">Order to Table</a>
        </div>

        <div class="menu-card" data-category="burgers">
            <img src="assets/images/burger.jpg" alt="Chicken Burger">
            <h3>Chicken Burger</h3>
            <p>Crispy chicken with fresh lettuce and special sauce.</p>
            <p class="menu-price">₺320,00</p>
            <a href="order.php?item=Chicken+Burger" class="add-btn">Order to Table</a>
        </div>

        <!-- PIZZAS -->

        <div class="menu-card" data-category="pizzas">
            <img src="assets/images/pizza.jpg" alt="Pepperoni and Mozzarella Pizza">
            <h3>Pepperoni &amp; Mozzarella Pizza</h3>
            <span class="popular-tag">★ Popular</span>
            <p>Tomato sauce, mozzarella, pepperoni and fresh basil.</p>
            <p class="menu-price">₺450,00</p>
            <a href="order.php?item=Pepperoni+%26+Mozzarella+Pizza" class="add-btn">Order to Table</a>
        </div>

        <div class="menu-card" data-category="pizzas">
            <img src="assets/images/pizza.jpg" alt="Margherita Pizza">
            <h3>Margherita Pizza</h3>
            <p>Tomato sauce, mozzarella and fresh basil.</p>
            <p class="menu-price">₺390,00</p>
            <a href="order.php?item=Margherita+Pizza" class="add-btn">Order to Table</a>
        </div>

        <div class="menu-card" data-category="pizzas">
            <img src="assets/images/pizza.jpg" alt="Four Cheese Pizza">
            <h3>Four Cheese Pizza</h3>
            <p>A delicious combination of four different cheeses.</p>
            <p class="menu-price">₺470,00</p>
            <a href="order.php?item=Four+Cheese+Pizza" class="add-btn">Order to Table</a>
        </div>

        <div class="menu-card" data-category="pizzas">
            <img src="assets/images/pizza.jpg" alt="Mexican Pizza">
            <h3>Mexican Pizza</h3>
            <p>Spicy peppers, cheese and special tomato sauce.</p>
            <p class="menu-price">₺460,00</p>
            <a href="order.php?item=Mexican+Pizza" class="add-btn">Order to Table</a>
        </div>

        <!-- SIDES & SNACKS -->

        <div class="menu-card" data-category="sides">
            <img src="assets/images/fries.jpg" alt="Crispy Fries">
            <h3>Crispy Fries</h3>
            <span class="popular-tag">★ Popular</span>
            <p>Golden and crispy freshly fried potatoes.</p>
            <p class="menu-price">₺120,00</p>
            <a href="order.php?item=Crispy+Fries" class="add-btn">Order to Table</a>
        </div>

        <div class="menu-card" data-category="sides">
            <img src="assets/images/fries.jpg" alt="Onion Rings">
            <h3>Onion Rings</h3>
            <p>Crunchy golden onion rings.</p>
            <p class="menu-price">₺140,00</p>
            <a href="order.php?item=Onion+Rings" class="add-btn">Order to Table</a>
        </div>

        <div class="menu-card" data-category="sides">
            <img src="assets/images/fries.jpg" alt="Chicken Wings">
            <h3>Chicken Wings</h3>
            <p>Grilled chicken wings with a special sauce.</p>
            <p class="menu-price">₺220,00</p>
            <a href="order.php?item=Chicken+Wings" class="add-btn">Order to Table</a>
        </div>

        <div class="menu-card" data-category="sides">
            <img src="assets/images/fries.jpg" alt="Chicken Nuggets">
            <h3>Chicken Nuggets</h3>
            <p>Crispy chicken bites served with dipping sauce.</p>
            <p class="menu-price">₺180,00</p>
            <a href="order.php?item=Chicken+Nuggets" class="add-btn">Order to Table</a>
        </div>

        <!-- SALADS -->

        <div class="menu-card" data-category="salads">
            <img src="assets/images/salad.jpg" alt="Caesar Salad">
            <h3>Caesar Salad</h3>
            <p>Fresh lettuce, grilled chicken and Caesar dressing.</p>
            <p class="menu-price">₺260,00</p>
            <a href="order.php?item=Caesar+Salad" class="add-btn">Order to Table</a>
        </div>

        <div class="menu-card" data-category="salads">
            <img src="assets/images/salad.jpg" alt="Greek Salad">
            <h3>Greek Salad</h3>
            <p>Fresh vegetables, olives and feta cheese.</p>
            <p class="menu-price">₺230,00</p>
            <a href="order.php?item=Greek+Salad" class="add-btn">Order to Table</a>
        </div>

        <div class="menu-card" data-category="salads">
            <img src="assets/images/salad.jpg" alt="Chicken Salad">
            <h3>Chicken Salad</h3>
            <p>Grilled chicken served with fresh garden greens.</p>
            <p class="menu-price">₺270,00</p>
            <a href="order.php?item=Chicken+Salad" class="add-btn">Order to Table</a>
        </div>

        <!-- DESSERTS -->

        <div class="menu-card" data-category="desserts">
            <img src="assets/images/dessert.jpg" alt="Chocolate Brownie">
            <h3>Chocolate Brownie</h3>
            <p>Rich chocolate brownie with a soft center.</p>
            <p class="menu-price">₺160,00</p>
            <a href="order.php?item=Chocolate+Brownie" class="add-btn">Order to Table</a>
        </div>

        <div class="menu-card" data-category="desserts">
            <img src="assets/images/dessert.jpg" alt="Cheesecake">
            <h3>Cheesecake</h3>
            <p>Creamy cheesecake with a sweet topping.</p>
            <p class="menu-price">₺190,00</p>
            <a href="order.php?item=Cheesecake" class="add-btn">Order to Table</a>
        </div>

        <div class="menu-card" data-category="desserts">
            <img src="assets/images/dessert.jpg" alt="Tiramisu">
            <h3>Tiramisu</h3>
            <p>Classic Italian coffee-flavored dessert.</p>
            <p class="menu-price">₺180,00</p>
            <a href="order.php?item=Tiramisu" class="add-btn">Order to Table</a>
        </div>

        <!-- DRINKS -->

        <div class="menu-card" data-category="drinks">
            <img src="assets/images/drinks.jpg" alt="Cola">
            <h3>Cola</h3>
            <span class="popular-tag">★ Popular</span>
            <p>Refreshing chilled cola.</p>
            <p class="menu-price">₺75,00</p>
            <a href="order.php?item=Cola" class="add-btn">Order to Table</a>
        </div>

        <div class="menu-card" data-category="drinks">
            <img src="assets/images/drinks.jpg" alt="Fresh Lemonade">
            <h3>Fresh Lemonade</h3>
            <p>Freshly prepared homemade lemonade.</p>
            <p class="menu-price">₺95,00</p>
            <a href="order.php?item=Fresh+Lemonade" class="add-btn">Order to Table</a>
        </div>

        <div class="menu-card" data-category="drinks">
            <img src="assets/images/drinks.jpg" alt="Iced Tea">
            <h3>Iced Tea</h3>
            <p>Cold and refreshing iced tea.</p>
            <p class="menu-price">₺80,00</p>
            <a href="order.php?item=Iced+Tea" class="add-btn">Order to Table</a>
        </div>

        <div class="menu-card" data-category="drinks">
            <img src="assets/images/drinks.jpg" alt="Milkshake">
            <h3>Milkshake</h3>
            <p>Rich and creamy vanilla milkshake.</p>
            <p class="menu-price">₺150,00</p>
            <a href="order.php?item=Milkshake" class="add-btn">Order to Table</a>
        </div>

        <div class="menu-card" data-category="drinks">
            <img src="assets/images/drinks.jpg" alt="Water">
            <h3>Water</h3>
            <p>Fresh bottled drinking water.</p>
            <p class="menu-price">₺30,00</p>
            <a href="order.php?item=Water" class="add-btn">Order to Table</a>
        </div>

    </section>

</main>

<footer>
    <p>© 2026 BITE Restaurant. All rights reserved.</p>
</footer>

<script>
    const filterButtons = document.querySelectorAll(".filter-btn");
    const menuCards = document.querySelectorAll(".menu-card");

    filterButtons.forEach(button => {
        button.addEventListener("click", () => {
            const category = button.dataset.filter;

            filterButtons.forEach(btn => {
                btn.classList.remove("active");
            });

            button.classList.add("active");

            menuCards.forEach(card => {
                if (category === "all" ||
                    card.dataset.category === category) {
                    card.style.display = "block";
                } else {
                    card.style.display = "none";
                }
            });
        });
    });
</script>

</body>
</html>
