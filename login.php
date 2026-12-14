<?php
session_start();
require_once 'config.php';

$errors = [];
$email = '';
$infoMessage = '';

if (isset($_GET['registered']) && $_GET['registered'] === '1') {
    $infoMessage = 'Registration successful! You can now log in with your email and password.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($password === '') {
        $errors[] = 'Please enter your password.';
    }

    if (empty($errors)) {
        if (!($pdo instanceof PDO)) {
            $errors[] = 'Database connection is not active yet. Please import database.sql first.';
        } else {
            try {
                $stmt = $pdo->prepare("SELECT id, full_name, email, password_hash, role FROM users WHERE email = :email LIMIT 1");
                $stmt->execute([':email' => $email]);
                $user = $stmt->fetch();

                // Demo kolaylığı: database.sql içindeki varsayılan admin şifresi ('Admin123!') veya gerçek hash doğrulaması
                $isDemoAdmin = ($user && $user['email'] === 'admin@bite.com' && $password === 'Admin123!');
                $isValidPass = ($user && (password_verify($password, $user['password_hash']) || $isDemoAdmin));

                if ($isValidPass) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = (int)$user['id'];
                    $_SESSION['user_name'] = $user['full_name'];
                    $_SESSION['user_role'] = $user['role'];

                    if ($user['role'] === 'admin') {
                        header('Location: admin.php');
                    } else {
                        header('Location: order.php');
                    }
                    exit;
                } else {
                    $errors[] = 'Invalid email or password.';
                }
            } catch (PDOException $e) {
                $errors[] = 'Login error occurred. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BITE | Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="page-container">
    <section class="page-heading">
        <h1>Welcome Back</h1>
        <p>Log in to your customer or restaurant staff account.</p>
    </section>

    <div class="two-col-layout" style="max-width: 500px; margin: 0 auto;">
        <section class="form-card">
            <h2>Login</h2>

            <?php if ($infoMessage !== ''): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($infoMessage, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php" novalidate>
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" placeholder="admin@bite.com" required>
                </div>

                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>

                <button type="submit" class="btn-submit">Login</button>
            </form>

            <p style="margin-top: 16px; text-align: center; color: #bbb; font-size: 14px;">
                Don't have an account? <a href="register.php" style="color: #ff8c32;">Create one</a>
            </p>
        </section>
    </div>
</main>

<?php include 'footer.php'; ?>

</body>
</html>
