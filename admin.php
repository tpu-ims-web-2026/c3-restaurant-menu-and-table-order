<?php
session_start();
require_once 'config.php';

// Yalnızca giriş yapmış admin kullanıcıları erişebilir.
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit;
}

if (!($pdo instanceof PDO)) {
    die('Veritabanı bağlantısı kurulamadı. config.php dosyasını kontrol edin.');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$errors = [];
$success = '';
$allowedStatuses = ['Pending', 'Preparing', 'Served', 'Paid'];
$allowedCategories = ['burgers', 'pizzas', 'sides', 'salads', 'desserts', 'drinks'];

// Görsel yükleme: yalnızca JPG/PNG, en fazla 1 MB.
function uploadProductImage(array $file): ?string
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Görsel yüklenirken bir hata oluştu.');
    }
    if ($file['size'] > 1024 * 1024) {
        throw new RuntimeException('Görsel en fazla 1 MB olabilir.');
    }

    $imageInfo = @getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
        throw new RuntimeException('Yalnızca geçerli JPG veya PNG görselleri yükleyebilirsiniz.');
    }

    $mime = $imageInfo['mime'] ?? '';
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png'
    ];
    if (!isset($extensions[$mime])) {
        throw new RuntimeException('Yalnızca JPG ve PNG formatları desteklenir.');
    }

    $uploadDir = __DIR__ . '/assets/images';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
        throw new RuntimeException('Görsel klasörü oluşturulamadı.');
    }

    $fileName = 'product_' . bin2hex(random_bytes(8)) . '.' . $extensions[$mime];
    $destination = $uploadDir . '/' . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Görsel sunucuya kaydedilemedi.');
    }

    return 'assets/images/' . $fileName;
}

function h($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// POST işlemleri
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $errors[] = 'Güvenlik doğrulaması başarısız. Sayfayı yenileyip tekrar deneyin.';
    } else {
        $action = $_POST['action'] ?? '';

        try {
            if ($action === 'save_product') {
                $id = (int)($_POST['product_id'] ?? 0);
                $name = trim($_POST['name'] ?? '');
                $category = trim($_POST['category'] ?? '');
                $description = trim($_POST['description'] ?? '');
                $price = filter_var($_POST['price'] ?? '', FILTER_VALIDATE_FLOAT);
                $isPopular = isset($_POST['is_popular']) ? 1 : 0;
                $isAvailable = isset($_POST['is_available']) ? 1 : 0;

                if ($name === '' || mb_strlen($name) > 120) {
                    throw new RuntimeException('Ürün adı boş olamaz ve 120 karakteri geçemez.');
                }
                if (!in_array($category, $allowedCategories, true)) {
                    throw new RuntimeException('Geçerli bir kategori seçin.');
                }
                if (mb_strlen($description) > 255) {
                    throw new RuntimeException('Açıklama 255 karakteri geçemez.');
                }
                if ($price === false || $price < 0) {
                    throw new RuntimeException('Geçerli bir fiyat girin.');
                }

                $newImage = uploadProductImage($_FILES['image'] ?? []);
                if ($id > 0) {
                    if ($newImage !== null) {
                        $stmt = $pdo->prepare(
                            'UPDATE menu_items
                             SET name = :name, category = :category, description = :description,
                                 price = :price, image_path = :image_path,
                                 is_popular = :is_popular, is_available = :is_available
                             WHERE id = :id'
                        );
                        $stmt->execute([
                            ':name' => $name, ':category' => $category,
                            ':description' => $description, ':price' => $price,
                            ':image_path' => $newImage, ':is_popular' => $isPopular,
                            ':is_available' => $isAvailable, ':id' => $id
                        ]);
                    } else {
                        $stmt = $pdo->prepare(
                            'UPDATE menu_items
                             SET name = :name, category = :category, description = :description,
                                 price = :price, is_popular = :is_popular,
                                 is_available = :is_available
                             WHERE id = :id'
                        );
                        $stmt->execute([
                            ':name' => $name, ':category' => $category,
                            ':description' => $description, ':price' => $price,
                            ':is_popular' => $isPopular, ':is_available' => $isAvailable,
                            ':id' => $id
                        ]);
                    }
                    $success = 'Ürün güncellendi.';
                } else {
                    if ($newImage === null) {
                        throw new RuntimeException('Yeni ürün eklemek için bir JPG veya PNG görseli seçin.');
                    }
                    $stmt = $pdo->prepare(
                        'INSERT INTO menu_items
                         (name, category, description, price, image_path, is_popular, is_available)
                         VALUES (:name, :category, :description, :price, :image_path, :is_popular, :is_available)'
                    );
                    $stmt->execute([
                        ':name' => $name, ':category' => $category,
                        ':description' => $description, ':price' => $price,
                        ':image_path' => $newImage, ':is_popular' => $isPopular,
                        ':is_available' => $isAvailable
                    ]);
                    $success = 'Yeni ürün eklendi.';
                }
            } elseif ($action === 'delete_product') {
                $id = (int)($_POST['product_id'] ?? 0);
                if ($id < 1) {
                    throw new RuntimeException('Geçersiz ürün numarası.');
                }
                // Siparişlerde kullanılan ürünler ilişkiler nedeniyle silinemeyebilir.
                $stmt = $pdo->prepare('DELETE FROM menu_items WHERE id = :id');
                $stmt->execute([':id' => $id]);
                $success = $stmt->rowCount() ? 'Ürün silindi.' : 'Silinecek ürün bulunamadı.';
            } elseif ($action === 'update_order') {
                $orderId = (int)($_POST['order_id'] ?? 0);
                $status = $_POST['status'] ?? '';
                if ($orderId < 1 || !in_array($status, $allowedStatuses, true)) {
                    throw new RuntimeException('Sipariş veya durum bilgisi geçersiz.');
                }
                $stmt = $pdo->prepare('UPDATE orders SET status = :status WHERE id = :id');
                $stmt->execute([':status' => $status, ':id' => $orderId]);
                $success = 'Sipariş durumu güncellendi.';
            }
        } catch (PDOException $e) {
            $errors[] = 'Veritabanı işlemi başarısız oldu. Ürün siparişlerde kullanılıyorsa silinemeyebilir.';
        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();
        }
    }
}

// Düzenleme için seçilmiş ürün
$editProduct = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM menu_items WHERE id = :id');
    $stmt->execute([':id' => (int)$_GET['edit']]);
    $editProduct = $stmt->fetch() ?: null;
}

// Liste verileri
$products = $pdo->query('SELECT * FROM menu_items ORDER BY id DESC')->fetchAll();
$orders = $pdo->query(
    'SELECT o.id, o.table_number, o.quantity, o.total_price, o.customer_note,
            o.status, o.created_at, m.name AS item_name
     FROM orders o
     INNER JOIN menu_items m ON m.id = o.menu_item_id
     ORDER BY o.id DESC'
)->fetchAll();

?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BITE | Admin Panel</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .admin-wrap{max-width:1200px;margin:35px auto;padding:0 18px;color:#eee}
        .admin-wrap h1,.admin-wrap h2{color:#ff8c32}
        .admin-section{background:#202020;border:1px solid #383838;border-radius:12px;padding:22px;margin:22px 0}
        .admin-form-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px}
        .admin-wrap label{display:block;margin:8px 0;color:#ddd}
        .admin-wrap input,.admin-wrap select,.admin-wrap textarea{width:100%;padding:11px;border-radius:6px;border:1px solid #555;background:#151515;color:#fff;box-sizing:border-box}
        .admin-wrap input[type=checkbox]{width:auto}
        .admin-btn{display:inline-block;background:#ff8c32;color:#171717;border:0;border-radius:6px;padding:10px 15px;font-weight:bold;cursor:pointer;text-decoration:none;margin:4px 2px}
        .admin-btn.secondary{background:#555;color:#fff}
        .admin-btn.danger{background:#b83242;color:#fff}
        .admin-table-wrap{overflow-x:auto}
        .admin-wrap table{width:100%;border-collapse:collapse;min-width:760px}
        .admin-wrap th,.admin-wrap td{padding:11px;border-bottom:1px solid #444;text-align:left;vertical-align:top}
        .admin-wrap th{color:#ffb36f}
        .admin-wrap td img{width:65px;height:52px;object-fit:cover;border-radius:5px}
        .admin-alert{padding:12px 15px;border-radius:7px;margin:12px 0;background:#293d2d;color:#c9f5d0}
        .admin-alert.error{background:#48272b;color:#ffd4d8}
        .admin-inline{display:inline}
        .admin-muted{color:#aaa;font-size:13px}
    </style>
</head>
<body>
<?php include 'header.php'; ?>
<main class="admin-wrap">
    <h1>Admin Panel</h1>
    <p>Hoş geldin, <?php echo h($_SESSION['user_name'] ?? 'Admin'); ?>.</p>

    <?php if ($success !== ''): ?><div class="admin-alert"><?php echo h($success); ?></div><?php endif; ?>
    <?php foreach ($errors as $error): ?><div class="admin-alert error"><?php echo h($error); ?></div><?php endforeach; ?>

    <section class="admin-section" id="product-form">
        <h2><?php echo $editProduct ? 'Ürünü Düzenle' : 'Yeni Ürün Ekle'; ?></h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo h($_SESSION['csrf_token']); ?>">
            <input type="hidden" name="action" value="save_product">
            <input type="hidden" name="product_id" value="<?php echo (int)($editProduct['id'] ?? 0); ?>">
            <div class="admin-form-grid">
                <div><label>Ürün adı</label><input name="name" maxlength="120" required value="<?php echo h($editProduct['name'] ?? ''); ?>"></div>
                <div><label>Kategori</label>
                    <select name="category" required>
                        <?php foreach ($allowedCategories as $category): ?>
                            <option value="<?php echo h($category); ?>" <?php echo (($editProduct['category'] ?? '') === $category) ? 'selected' : ''; ?>><?php echo h(ucfirst($category)); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div><label>Fiyat (₺)</label><input type="number" name="price" min="0" step="0.01" required value="<?php echo h($editProduct['price'] ?? ''); ?>"></div>
                <div><label>Ürün görseli (JPG/PNG, en fazla 1 MB)</label><input type="file" name="image" accept=".jpg,.jpeg,.png,image/jpeg,image/png"></div>
            </div>
            <label>Açıklama</label>
            <textarea name="description" maxlength="255" rows="3"><?php echo h($editProduct['description'] ?? ''); ?></textarea>
            <p>
                <label><input type="checkbox" name="is_popular" value="1" <?php echo !empty($editProduct['is_popular']) ? 'checked' : ''; ?>> Popüler ürün</label>
                <label><input type="checkbox" name="is_available" value="1" <?php echo !isset($editProduct['is_available']) || !empty($editProduct['is_available']) ? 'checked' : ''; ?>> Satışta</label>
            </p>
            <?php if (!empty($editProduct['image_path'])): ?>
                <p class="admin-muted">Mevcut görsel: <?php echo h($editProduct['image_path']); ?> (Yeni görsel seçmezsen korunur.)</p>
            <?php endif; ?>
            <button class="admin-btn" type="submit"><?php echo $editProduct ? 'Değişiklikleri Kaydet' : 'Ürün Ekle'; ?></button>
            <?php if ($editProduct): ?><a class="admin-btn secondary" href="admin.php">Vazgeç</a><?php endif; ?>
        </form>
    </section>

    <section class="admin-section">
        <h2>Ürünler (<?php echo count($products); ?>)</h2>
        <div class="admin-table-wrap">
        <table>
            <thead><tr><th>Görsel</th><th>Ürün</th><th>Kategori</th><th>Fiyat</th><th>Popüler</th><th>Durum</th><th>İşlemler</th></tr></thead>
            <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><img src="<?php echo h($product['image_path']); ?>" alt=""></td>
                    <td><?php echo h($product['name']); ?></td>
                    <td><?php echo h($product['category']); ?></td>
                    <td>₺<?php echo number_format((float)$product['price'], 2, ',', '.'); ?></td>
                    <td><?php echo !empty($product['is_popular']) ? 'Evet' : 'Hayır'; ?></td>
                    <td><?php echo !empty($product['is_available']) ? 'Satışta' : 'Tükendi'; ?></td>
                    <td>
                        <a class="admin-btn secondary" href="admin.php?edit=<?php echo (int)$product['id']; ?>#product-form">Düzenle</a>
                        <form class="admin-inline" method="POST" onsubmit="return confirm('Bu ürünü silmek istediğine emin misin?');">
                            <input type="hidden" name="csrf_token" value="<?php echo h($_SESSION['csrf_token']); ?>">
                            <input type="hidden" name="action" value="delete_product">
                            <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                            <button class="admin-btn danger" type="submit">Sil</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$products): ?><tr><td colspan="7">Henüz ürün yok.</td></tr><?php endif; ?>
            </tbody>
        </table>
        </div>
    </section>

    <section class="admin-section">
        <h2>Sipariş Yönetimi (<?php echo count($orders); ?>)</h2>
        <div class="admin-table-wrap">
        <table>
            <thead><tr><th>No</th><th>Masa</th><th>Ürün</th><th>Adet</th><th>Toplam</th><th>Müşteri Notu</th><th>Tarih</th><th>Durum</th></tr></thead>
            <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td>#<?php echo (int)$order['id']; ?></td>
                    <td><?php echo (int)$order['table_number']; ?></td>
                    <td><?php echo h($order['item_name']); ?></td>
                    <td><?php echo (int)$order['quantity']; ?></td>
                    <td>₺<?php echo number_format((float)$order['total_price'], 2, ',', '.'); ?></td>
                    <td><?php echo h($order['customer_note'] ?? '-'); ?></td>
                    <td><?php echo h($order['created_at']); ?></td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo h($_SESSION['csrf_token']); ?>">
                            <input type="hidden" name="action" value="update_order">
                            <input type="hidden" name="order_id" value="<?php echo (int)$order['id']; ?>">
                            <select name="status">
                                <?php foreach ($allowedStatuses as $status): ?>
                                    <option value="<?php echo h($status); ?>" <?php echo $order['status'] === $status ? 'selected' : ''; ?>><?php echo h($status); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button class="admin-btn" type="submit">Güncelle</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$orders): ?><tr><td colspan="8">Henüz sipariş bulunmuyor.</td></tr><?php endif; ?>
            </tbody>
        </table>
        </div>
    </section>
</main>
<?php include 'footer.php'; ?>
</body>
</html>
