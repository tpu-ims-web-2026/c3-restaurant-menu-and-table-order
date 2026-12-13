<?php
$errors = [];
$successMessage = '';
$name = '';
$email = '';
$subject = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || mb_strlen($name) < 2) {
        $errors[] = 'Please enter your full name (at least 2 characters).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($subject === '') {
        $errors[] = 'Please select or enter a subject.';
    }
    if ($message === '' || mb_strlen($message) < 10) {
        $errors[] = 'Your message must be at least 10 characters long.';
    }

    if (empty($errors)) {
        $successMessage = 'Thank you, ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '! Your message has been received. We will get back to you shortly.';
        $name = '';
        $email = '';
        $subject = '';
        $message = '';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BITE | Contact Us</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="page-container">
    <section class="page-heading">
        <h1>Contact BITE</h1>
        <p>Questions, feedback, or private event inquiries? Reach out to us.</p>
    </section>

    <div class="two-col-layout">
        <!-- Sol Kısım: Restoran İletişim Bilgileri -->
        <section class="info-card">
            <h2>Restaurant Information</h2>
            <div class="info-item">
                <strong>Address</strong>
                <p>Bagdat Caddesi No: 142, Kadikoy / Istanbul</p>
            </div>
            <div class="info-item">
                <strong>Phone</strong>
                <p>+90 (216) 555 01 99</p>
            </div>
            <div class="info-item">
                <strong>Email</strong>
                <p>hello@biterestaurant-demo.com</p>
            </div>
            <div class="info-item">
                <strong>Opening Hours</strong>
                <p>Monday – Friday: 11:00 – 23:00<br>Saturday – Sunday: 10:00 – 00:00</p>
            </div>
        </section>

        <!-- Sağ Kısım: İletişim Formu -->
        <section class="form-card">
            <h2>Send Us a Message</h2>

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

            <form id="contactForm" method="POST" action="contact.php" novalidate>
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Your name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" placeholder="you@example.com" required>
                </div>

                <div class="form-group">
                    <label for="subject">Subject *</label>
                    <select id="subject" name="subject" required>
                        <option value="">-- Choose a topic --</option>
                        <option value="General Question" <?php echo ($subject === 'General Question') ? 'selected' : ''; ?>>General Question</option>
                        <option value="Table & Group Event" <?php echo ($subject === 'Table & Group Event') ? 'selected' : ''; ?>>Table &amp; Group Event</option>
                        <option value="Menu & Allergens" <?php echo ($subject === 'Menu & Allergens') ? 'selected' : ''; ?>>Menu &amp; Allergens</option>
                        <option value="Feedback" <?php echo ($subject === 'Feedback') ? 'selected' : ''; ?>>Feedback</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="message">Message * <small id="charCount">(0 / 500)</small></label>
                    <textarea id="message" name="message" rows="5" maxlength="500" placeholder="Write your message here..." required><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <p id="jsContactError" class="js-error-text"></p>
                <button type="submit" class="btn-submit">Send Message</button>
            </form>
        </section>
    </div>
</main>

<?php include 'footer.php'; ?>

<script>
    const contactForm = document.getElementById('contactForm');
    const messageInput = document.getElementById('message');
    const charCount = document.getElementById('charCount');
    const jsContactError = document.getElementById('jsContactError');

    // Canlı karakter sayacı (DOM etkileşimi)
    function updateCounter() {
        charCount.textContent = '(' + messageInput.value.length + ' / 500)';
    }
    updateCounter();
    messageInput.addEventListener('input', updateCounter);

    // İstemci taraflı (JavaScript) form doğrulama
    contactForm.addEventListener('submit', function(e) {
        const nameVal = document.getElementById('name').value.trim();
        const emailVal = document.getElementById('email').value.trim();
        const subjectVal = document.getElementById('subject').value.trim();
        const msgVal = messageInput.value.trim();

        if (nameVal.length < 2) {
            e.preventDefault();
            jsContactError.textContent = 'Please enter your name (at least 2 characters).';
            return;
        }
        if (!emailVal.includes('@') || !emailVal.includes('.')) {
            e.preventDefault();
            jsContactError.textContent = 'Please enter a valid email address.';
            return;
        }
        if (subjectVal === '') {
            e.preventDefault();
            jsContactError.textContent = 'Please choose a subject.';
            return;
        }
        if (msgVal.length < 10) {
            e.preventDefault();
            jsContactError.textContent = 'Please write a message of at least 10 characters.';
            return;
        }
        jsContactError.textContent = '';
    });
</script>

</body>
</html>
