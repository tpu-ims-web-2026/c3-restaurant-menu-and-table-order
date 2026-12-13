<?php
session_start();

// Menüdeki tüm ürünler ve fiyatları (menu.php ile birebir aynı)
$menuItems = [
    'Classic Burger' => 350,
    'Cheese Burger' => 380,
    'BBQ Burger' => 410,
    'Chicken Burger' => 320,
    'Pepperoni & Mozzarella Pizza' => 450,
    'Margherita Pizza' => 390,
    'Four Cheese Pizza' => 470,
    'Mexican Pizza' => 460,
    'Crispy Fries' => 120,
    'Onion Rings' => 140,
    'Chicken Wings' => 220,
    'Chicken Nuggets' => 180,
    'Caesar Salad' => 260,
    'Greek Salad' => 230,
    'Chicken Salad' => 270,
    'Chocolate Brownie' => 160,
    'Cheesecake' => 190,
    'Tiramisu' => 180,
    'Cola' => 75,
    'Fresh Lemonade' => 95,
    'Iced Tea' => 80,
    'Milkshake' => 150,
    'Water' => 30
];

if (!isset($_SESSION['table_orders'])) {$_SESSION['table_orders'] = [];
}

$errors = [];$successMessage = '';

// Menü sayfasından "Order to Table" ile gelindiyse ürünü otomatik seç
$selectedItem =$_GET['item'] ?? 'Classic Burger';
if (!array_key_exists($selectedItem, $menuItems)) {$selectedItem = 'Classic Burger';
}

$tableNumber = '';$quantity = 1;
$customerNote = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tableNumber = trim($_POST['table_number'] ?? '');
    $selectedItem = trim($_POST['menu_item'] ?? '');
    $quantity = (int)($_POST['quantity'] ?? 0);
    $customerNote = trim($_POST['customer_note'] ?? '');

    // Sunucu taraflı (PHP) doğrulama
    $tableInt = filter_var($tableNumber, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 12]
    ]);

    if ($tableInt === false) {$errors[] = 'Please select a valid table number (Table 1 - 12).';
    }
    if (!array_key_exists($selectedItem, $menuItems)) {$errors[] = 'Please select a valid dish from our menu.';
    }
    if ($quantity < 1 || $quantity > 20) {$errors[] = 'Quantity must be between 1 and 20.';
    }
    if (mb_strlen($customerNote) > 200) {$errors[] = 'Order note cannot exceed 200 characters.';
    }

    if (empty($errors)) {
        $unitPrice =$menuItems[$selectedItem];$totalPrice = $unitPrice * $quantity;

        // Siparişi oturuma (ve ileride veritabanına) kaydet
        $_SESSION['table_orders'][] = [
            'table_no' => $tableInt,
            'item' => $selectedItem,
            'quantity' => $quantity,
            'total' => $totalPrice,
            'note' => $customerNote,
            'time' => date('H:i')
        ];

        $successMessage = 'Order confirmed for Table ' . $tableInt . ': ' .$quantity . 'x ' . htmlspecialchars($selectedItem, ENT_QUOTES, 'UTF-8') . ' (₺' . number_format($totalPrice, 2, ',', '.') . ').';
        $customerNote = '';$quantity = 1;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BITE | Order to Table</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="page-container">
    <section class="page-heading">
        <h1>Order to Your Table</h1>
        <p>Select your table number, pick your favorite dish, and send your order directly to our kitchen.</p>
    </section>

    <div class="two-col-layout">
        <!-- Sol Kısım: Masaya Sipariş Formu -->
        <section class="form-card">
            <h2>New Table Order</h2>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as$err): ?>
                            <li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if ($successMessage !== ''): ?>
                <div class="alert alert-success">
                    <?php echo $successMessage; ?>
                </div>
            <?php endif; ?>

            <form id="tableOrderForm" method="POST" action="order.php" novalidate>
                <div class="form-group">
                    <label for="table_number">Table Number *</label>
                    <select id="table_number" name="table_number" required>
                        <option value="">-- Select Your Table --</option>
                        <?php for ($t = 1; $t <= 12; $t++): ?>
                            <option value="<?php echo $t; ?>" <?php echo ((string)$tableNumber === (string)$t) ? 'selected' : ''; ?>>
                                Table <?php echo $t; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="menu_item">Select Dish *</label>
                    <select id="menu_item" name="menu_item" required>
                        <?php foreach ($menuItems as $dishName =>$dishPrice): ?>
                            <option value="<?php echo htmlspecialchars($dishName, ENT_QUOTES, 'UTF-8'); ?>"
                                    data-price="<?php echo $dishPrice; ?>"
                                    <?php echo ($selectedItem ===$dishName) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($dishName, ENT_QUOTES, 'UTF-8'); ?> — ₺<?php echo number_format($dishPrice, 2, ',', '.'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity (1 - 20) *</label>
                    <input type="number" id="quantity" name="quantity" min="1" max="20" value="<?php echo (int)$quantity; ?>" required>
                </div>

                <div class="form-group">
                    <label for="customer_note">Special Note (Optional)</label>
                    <input type="text" id="customer_note" name="customer_note" maxlength="200" value="<?php echo htmlspecialchars($customerNote, ENT_QUOTES, 'UTF-8'); ?>" placeholder="e.g. No onions, extra sauce...">
                </div>

                <!-- Canlı Fiyat Hesaplama Kutusu -->
                <div class="order-summary-box">
                    <div class="order-summary-row">
                        <span>Unit Price:</span>
                        <span id="unitPriceDisplay">₺350,00</span>
                    </div>
                    <div class="order-summary-row">
                        <span>Quantity:</span>
                        <span id="qtyDisplay">1</span>
                    </div>
                    <div class="order-summary-total">
                        <span>Total Amount:</span>
                        <span id="totalPriceDisplay">₺350,00</span>
                    </div>
                </div>

                <p id="jsOrderError" class="js-error-text"></p>
                <button type="submit" class="btn-submit">Confirm Table Order</button>
            </form>
        </section>

        <!-- Sağ Kısım: Verilen Masa Siparişleri Listesi -->
        <section class="info-card">
            <h2>Active Table Orders</h2>
            <p style="color:#bbb; font-size:14px; margin-bottom:15px;">
                Orders placed during this session are listed below. You can also browse the <a href="menu.php" style="color:#ff8c32;">full menu</a> to add more dishes.
            </p>

            <?php if (empty($_SESSION['table_orders'])): ?>
                <div class="order-summary-box">
                    <p style="color:#aaa; font-size:14px;">No table orders placed yet. Use the form on the left to send your first order to the kitchen!</p>
                </div>
            <?php else: ?>
                <table class="order-history-table">
                    <thead>
                        <tr>
                            <th>Table</th>
                            <th>Dish</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Note</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_reverse($_SESSION['table_orders']) as$ord): ?>
                            <tr>
                                <td><strong>#<?php echo (int)$ord['table_no']; ?></strong></td>
                                <td><?php echo htmlspecialchars($ord['item'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo (int)$ord['quantity']; ?>x</td>
                                <td style="color:#ff8c32;">₺<?php echo number_format($ord['total'], 2, ',', '.'); ?></td>
                                <td><?php echo $ord['note'] !== '' ? htmlspecialchars($ord['note'], ENT_QUOTES, 'UTF-8') : '-'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </div>
</main>

<?php include 'footer.php'; ?>

<script>
    const orderForm = document.getElementById('tableOrderForm');
    const menuSelect = document.getElementById('menu
