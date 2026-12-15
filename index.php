
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BITE | Home</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .bite-hero {
            text-align: center;
            padding: 100px 20px;
            background: linear-gradient(135deg, #202020, #111);
        }

        .bite-hero h1 {
            color: #ff8c32;
            font-size: 55px;
            margin-bottom: 15px;
        }

        .bite-hero p {
            color: #ddd;
            font-size: 20px;
            margin-bottom: 30px;
        }

        .bite-btn {
            display: inline-block;
            background: #ff8c32;
            color: #111;
            padding: 14px 30px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
        }

        .bite-popular {
            padding: 55px 5%;
            text-align: center;
        }

        .bite-popular h2 {
            color: #ff8c32;
            font-size: 34px;
            margin-bottom: 35px;
        }

        .bite-food-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 25px;
        }

        .bite-food-card {
            background: #202020;
            border-radius: 12px;
            padding: 15px;
            transition: transform .3s;
        }

        .bite-food-card:hover {
            transform: translateY(-6px);
        }

        .bite-food-card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            border-radius: 9px;
        }

        .bite-food-card h3 {
            color: white;
            margin: 15px 0 8px;
        }

        .bite-food-card p {
            color: #ff8c32;
            font-weight: bold;
        }

        .bite-menu-link {
            margin-top: 35px;
        }
    </style>
</head>

<body>

<?php include 'header.php'; ?>

<main>

    <!-- HERO SECTION -->
    <section class="bite-hero">
        <h1>Welcome to BITE</h1>
        <p>Fresh food, unforgettable taste.</p>

        <a href="menu.php" class="bite-btn">
            Explore Our Menu
        </a>
    </section>

    <!-- POPULAR FOODS -->
    <section class="bite-popular">

        <h2>Our Popular Dishes</h2>

        <div class="bite-food-grid">

            <div class="bite-food-card">
                <img src="assets/images/burger.jpg" alt="Classic Burger">
                <h3>Classic Burger</h3>
                <p>₺350,00</p>
            </div>

            <div class="bite-food-card">
                <img src="assets/images/pizza.jpg" alt="Pepperoni Pizza">
                <h3>Pepperoni Pizza</h3>
                <p>₺450,00</p>
            </div>

            <div class="bite-food-card">
                <img src="assets/images/fries.jpg" alt="Crispy Fries">
                <h3>Crispy Fries</h3>
                <p>₺120,00</p>
            </div>

            <div class="bite-food-card">
                <img src="assets/images/drinks.jpg" alt="Cola">
                <h3>Cola</h3>
                <p>₺75,00</p>
            </div>

        </div>

        <div class="bite-menu-link">
            <a href="menu.php" class="bite-btn">
                Check Our Menu
            </a>
        </div>

    </section>

</main>

<?php include 'footer.php'; ?>

</body>
</html>
