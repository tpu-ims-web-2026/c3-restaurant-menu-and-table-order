<?php
session_start();
require_once 'config.php';

$errors = [];
$fullName = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    if ($fullName === '' || mb_strlen($fullName) < 2) {
        $errors[] = 'Please enter your full name (at least 2 characters).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters long.';
    }
    if ($password !== $passwordConfirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        if (!($pdo instanceof PDO)) {
            $errors[] = 'Database connection is not active yet. Please import database.sql first.';
        } else {
            try {
                // E-posta zaten kayıtlı mı kontrol et
                $checkStmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
                $checkStmt->execute([':email' => $email]);

                if ($checkStmt->fetch()) {
                    $errors[] = 'This email address is already registered.';
                } else {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $insertStmt = $pdo->prepare(
                        "INSERT INTO users (full_name, email, password_hash, role)
                         VALUES (:full_name, :email, :password_hash, 'customer')"
                    );
                    $insertStmt->execute([
                        ':full_name'     => $fullName,
                        ':email'         => $email,
                        ':password_hash' => $hashedPassword
                    ]);

                    header('Location: login.php?registered=1');
                    exit;
                }
            } catch (PDOException $e) {
                $errors[] = 'Registration failed due to a database error.';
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
    <title>BITE | Create Account</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="page-container">
    <section class="page-heading">
        <h1>Create an Account</h1>
        <p>Register to track your table orders faster at BITE Restaurant.</p>
    </section>

    <div class="two-col-layout" style="max-width: 520px; margin: 0 auto;">
        <section class="form-card">
            <h2>Sign Up</h2>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form id="registerForm" method="POST" action="register.php" novalidate>
                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Password (min. 6 characters) *</label>
                    <input type="password" id="password" name="password" minlength="6" required>
                </div>

                <div class="form-group">
                    <label for="password_confirm">Confirm Password *</label>
                    <input type="password" id="password_confirm" name="password_confirm" minlength="6" required>
                </div>

                <p id="jsRegError" class="js-error-text"></p>
                <button type="submit" class="btn-submit">Register</button>
            </form>

            <p style="margin-top: 16px; text-align: center; color: #bbb; font-size: 14px;">
                Already have an account? <a href="login.php" style="color: #ff8c32;">Login here</a>
            </p>
        </section>
    </div>
</main>

<?php include 'footer.php'; ?>

<script>
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        const nameVal = document.getElementById('full_name').value.trim();
        const emailVal = document.getElementById('email').value.trim();
        const passVal = document.getElementById('password').value;
        const passConf = document.getElementById('password_confirm').value;
        const errBox = document.getElementById('jsRegError');

        if (nameVal.length < 2) {
            e.preventDefault();
            errBox.textContent = 'Please enter your full name.';
            return;
        }
        if (!emailVal.includes('@')) {
            e.preventDefault();
            errBox.textContent = 'Please enter a valid email address.';
            return;
        }
        if (passVal.length < 6) {
            e.preventDefault();
            errBox.textContent = 'Password must be at least 6 characters.';
            return;
        }
        if (passVal !== passConf) {
            e.preventDefault();
            errBox.textContent = 'Passwords do not match.';
            return;
        }
        errBox.textContent = '';
    });
</script>

</body>
</html>
