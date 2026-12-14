<?php
session_start();
require_once 'config.php';

// Varsayılan yedek menü listesi (veritabanı henüz kurulmadıysa devreye girer)
$fallbackItems = [
    ['id' => 1, 'name' => 'Classic Burger', 'price' => 350, 'is_available' => 1],
    ['id' => 2, 'name' => 'Cheese Burger', 'price' => 380, 'is_available' => 1],
    ['id' => 3, 'name' => 'BBQ Burger', 'price' => 410, 'is_available' => 1],
    ['id' => 4, 'name' => 'Chicken Burger', 'price' => 320, 'is_available' => 1],
    ['id' => 5, 'name' => 'Pepperoni & Mozzarella Pizza', 'price' => 450, 'is_available' => 1],
    ['id' => 6, 'name' => 'Margherita Pizza', 'price' => 390, 'is_available' => 1],
    ['id' => 7, 'name' => 'Four Cheese Pizza', 'price' => 470, 'is_available' => 1],
    ['id' => 8, 'name' => 'Mexican Pizza', 'price' => 460, 'is_available' => 1],
    ['id' => 9, 'name' => 'Crispy Fries', 'price' => 120, 'is_available' => 1],
    ['id' => 10, 'name' => 'Onion Rings', 'price' => 140, 'is_available' => 1],
    ['id' => 11, 'name' => 'Chicken Wings', 'price' => 220, 'is_available' => 1],
    ['id' => 12, 'name' => 'Chicken Nuggets', 'price' => 180, 'is_available' => 1],
    ['id' => 13, 'name' => 'Caesar Salad', 'price' => 260, 'is_available' => 1],
    ['id' => 14, 'name' => 'Greek Salad', 'price' => 230, 'is_available' => 1],
    ['id' => 15, 'name' => 'Chicken Salad', 'price' => 270, 'is_available' => 1],
    ['id' => 16, 'name' => 'Chocolate Brownie', 'price' => 160, 'is_available' => 1],
    ['id' => 17, 'name' => 'Cheesecake', 'price' => 190, 'is_available' => 1],
    ['id' => 18, 'name' => 'Tiramisu', 'price' => 180, 'is_available' => 1],
    ['id' => 19, 'name' => 'Cola', 'price' => 75, 'is_available' => 1],
    ['id' => 20, 'name' => 'Fresh Lemonade', 'price' => 95, 'is_available' => 1],
    ['id' => 21, 'name' => 'Iced Tea', 'price' => 80, 'is_available' => 1],
    ['id' => 22, 'name' => 'Milkshake', 'price' => 150, 'is_available' => 1],
    ['id' => 23, 'name' => 'Water', 'price' => 30, 'is_available' => 1]
];

$allMenuItems = $fallbackItems;
$usingDatabase = false;

if ($pdo instanceof PDO) {
    try {
        $stmt = $pdo->query("SELECT id, name, price, is_available FROM menu_items ORDER BY id ASC");
        $rows = $stmt->fetchAll();
        if (!empty($rows)) {
            $allMenuItems = $rows;
            $usingDatabase = true;
        }
    } catch (PDOException $e) {
        $usingDatabase = false;
    }
}

if (!isset($_SESSION['table_orders'])) {
    $_SESSION['table_orders'] = [];
}

$errors = [];
$successMessage = '';

$selectedItemName = $_GET['item'] ?? 'Classic Burger';
$tableNumber = '';
$quantity = 1;
$customerNote = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tableNumber = trim($_POST['table_number'] ?? '');
    $selectedItemId = (int)($_POST['menu_item_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 0);
    $customerNote = trim($_POST['customer_note'] ?? '');

    $tableInt = filter_var($tableNumber, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 12]
    ]);

    if ($tableInt === false) {
        $errors[] = 'Please select a valid table number (Table 1 - 12).';
    }
    if ($quantity < 1 || $quantity > 20) {
        $errors[] = 'Quantity must be between 1 and 20.';
    }
    if (mb_strlen($customerNote) > 200) {
        $errors[] = 'Order note cannot exceed 200 characters.';
    }

    // Seçilen ürünü bul ve C3 İmza Kuralını (stok/müsaitlik durumu) kontrol et
    $chosenProduct = null;
    foreach ($allMenuItems as $m) {
        if ((int)$m['id'] === $selectedItemId) {
            $chosenProduct = $m;
            break;
        }
    }

    if ($chosenProduct === null) {
        $errors[] = 'Please select a valid dish from our menu.';
    } elseif ((int)$chosenProduct['is_available'] !== 1) {
        // C3 Signature Rule: Tükenen / pasif ürün sipariş edilemez
        $errors[] = 'Sorry, "' . htmlspecialchars($chosenProduct['name'], ENT_QUOTES, 'UTF-8') . '" is currently sold out and cannot be ordered.';
    }

    if (empty($errors) && $chosenProduct !== null) {
        $unitPrice = (float)$chosenProduct['price'];
        $totalPrice = $unitPrice * $quantity;
        $selectedItemName = $chosenProduct['name'];

        if ($usingDatabase) {
            try {
                $userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
                $insertStmt = $pdo->prepare(
                    "INSERT INTO orders (table_number, menu_item_id, user_id, quantity, total_price, customer_note, status)
                     VALUES (:table_number, :menu_item_id, :user_id, :quantity, :total_price, :customer_note, 'Pending')"
                );
                $insertStmt->execute([
                    ':table_number' => $tableInt,
                    ':menu_item_id' => (int)$chosenProduct['id'],
                    ':user_id'      => $userId,
                    ':quantity'     => $quantity,
                    ':total_price'  => $totalPrice,
                    ':customer_note'=> $customerNote !== '' ? $customerNote : null
                ]);
            } catch (PDOException $e) {
                $errors[] = 'Database error while saving your order. Please try again.';
            }
        } else {
            $_SESSION['table_orders'][] = [
                'table_no' => $tableInt,
                'item' => $chosenProduct['name'],
                'quantity' => $quantity,
                'total' => $totalPrice,
                'note' => $customerNote,
                'status' => 'Pending'
            ];
        }

        if (empty($errors)) {
            $successMessage = 'Order sent to kitchen for Table ' . $tableInt . ': ' . $quantity . 'x ' . htmlspecialchars($chosenProduct['name'], ENT_QUOTES, 'UTF-8') . ' (₺' . number_format($totalPrice, 2, ',', '.') . ').';
            $customerNote = '';
            $quantity = 1;
        }
    }
}

// Aktif masa siparişlerini çek (Veritabanı varsa MySQL'den, yoksa Session'dan)
$activeOrders = [];
if ($usingDatabase) {
    try {
        $ordStmt = $pdo->query(
            "SELECT o.table_number AS table_no, m.name AS item, o.quantity, o.total_price AS total, o.customer_note AS note, o.status
             FROM orders o
             INNER JOIN menu_items m ON o.menu_item_id = m.id
             WHERE o.status != 'Paid'
             ORDER BY o.id DESC
             LIMIT 15"
        );
        $activeOrders = $ordStmt->fetchAll();
    } catch (PDOException $e) {
        $activeOrders = [];
    }
} else {
    $activeOrders = array_reverse($_SESSION['table_orders']);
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
                        <?php foreach ($errors as $err): ?>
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
                    <label for="menu_item_id">Select Dish *</label>
                    <select id="menu_item_id" name="menu_item_id" required>
                        <?php foreach ($allMenuItems as $dish): ?>
                            <?php $available = ((int)$dish['is_available'] === 1); ?>
                            <option value="<?php echo (int)$dish['id']; ?>"
                                    data-price="<?php echo (float)$dish['price']; ?>"
                                    <?php echo (!$available) ? 'disabled' : ''; ?>
                                    <?php echo ($selectedItemName === $dish['name']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($dish['name'], ENT_QUOTES, 'UTF-8'); ?> — ₺<?php echo number_format((float)$dish['price'], 2, ',', '.'); ?>
                                <?php echo (!$available) ? ' (Sold Out)' : ''; ?>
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
                Live kitchen queue for open table orders. Need more dishes? Check our <a href="menu.php" style="color:#ff8c32;">full menu</a>.
            </p>

            <?php if (empty($activeOrders)): ?>
                <div class="order-summary-box">
                    <p style="color:#aaa; font-size:14px;">No active table orders yet. Use the form on the left to send your first order to the kitchen!</p>
                </div>
            <?php else: ?>
                <table class="order-history-table">
                    <thead>
                        <tr>
                            <th>Table</th>
                            <th>Dish</th>
                            <th>Qty</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($activeOrders as $ord): ?>
                            <tr>
                                <td><strong>#<?php echo (int)$ord['table_no']; ?></strong></td>
                                <td>
                                    <?php echo htmlspecialchars($ord['item'], ENT_QUOTES, 'UTF-8'); ?>
                                    <?php if (!empty($ord['note'])): ?>
                                        <br><small style="color:#aaa;">Note: <?php echo htmlspecialchars($ord['note'], ENT_QUOTES, 'UTF-8'); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo (int)$ord['quantity']; ?>x</td>
                                <td style="color:#ff8c32;">₺<?php echo number_format((float)$ord['total'], 2, ',', '.'); ?></td>
                                <td><?php echo htmlspecialchars($ord['status'] ?? 'Pending', ENT_QUOTES, 'UTF-8'); ?></td>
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
    const menuSelect = document.getElementById('menu_item_id');
    const qtyInput = document.getElementById('quantity');
    const unitPriceDisplay = document.getElementById('unitPriceDisplay');
    const qtyDisplay = document.getElementById('qtyDisplay');
    const totalPriceDisplay = document.getElementById('totalPriceDisplay');
    const jsOrderError = document.getElementById('jsOrderError');

    function formatTL(amount) {
        return '₺' + amount.toFixed(2).replace('.', ',');
    }

    function updateOrderSummary() {
        const selectedOption = menuSelect.options[menuSelect.selectedIndex];
        const unitPrice = parseFloat(selectedOption.getAttribute('data-price')) || 0;
        const qty = parseInt(qtyInput.value, 10) || 1;
        const total = unitPrice * qty;

        unitPriceDisplay.textContent = formatTL(unitPrice);
        qtyDisplay.textContent = qty;
        totalPriceDisplay.textContent = formatTL(total);
    }

    menuSelect.addEventListener('change', updateOrderSummary);
    qtyInput.addEventListener('input', updateOrderSummary);
    updateOrderSummary();

    orderForm.addEventListener('submit', function(e) {
        const tableVal = document.getElementById('table_number').value;
        const qtyVal = parseInt(qtyInput.value, 10);

        if (tableVal === '') {
            e.preventDefault();
            jsOrderError.textContent = 'Please select your table number before ordering.';
            return;
        }
        if (isNaN(qtyVal) || qtyVal < 1 || qtyVal > 20) {
            e.preventDefault();
            jsOrderError.textContent = 'Please enter a valid quantity between 1 and 20.';
            return;
        }
        jsOrderError.textContent = '';
    });
</script>

</body>
</html>
