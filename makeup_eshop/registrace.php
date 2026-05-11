<?php
// ============================================
// Registrace uživatele
// ============================================

session_start();
require_once 'config.php';

$chyba = '';
$uspech = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jmeno = trim(htmlspecialchars($_POST['jmeno'] ?? ''));
    $email = trim($_POST['email'] ?? '');
    $heslo = $_POST['heslo'] ?? '';
    $heslo2 = $_POST['heslo2'] ?? '';

    // Validace
    if (empty($jmeno) || empty($email) || empty($heslo)) {
        $chyba = 'Vyplňte všechna pole.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $chyba = 'Neplatná e-mailová adresa.';
    } elseif (strlen($heslo) < 6) {
        $chyba = 'Heslo musí mít alespoň 6 znaků.';
    } elseif ($heslo !== $heslo2) {
        $chyba = 'Hesla se neshodují.';
    } else {
        $pdo = pripojDB();

        // Kontrola duplicitního e-mailu (Prepared Statement)
        $stmt = $pdo->prepare("SELECT id FROM uzivatele WHERE email = :email");
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            $chyba = 'Tento e-mail je již registrován.';
        } else {
            // Hashování hesla
            $hesloHash = password_hash($heslo, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO uzivatele (email, heslo, jmeno) VALUES (:email, :heslo, :jmeno)");
            $stmt->execute([
                ':email' => $email,
                ':heslo' => $hesloHash,
                ':jmeno' => $jmeno,
            ]);
            $uspech = 'Registrace proběhla úspěšně! Nyní se můžete přihlásit.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrace – glam.cz</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header">
    <a href="index.php" class="logo">glam<span>.</span>cz</a>
    <nav class="nav-links">
        <a href="prihlasit.php">Přihlásit</a>
        <a href="kosik.php" class="cart-btn">🛍️ Košík</a>
    </nav>
</header>

<main class="container">
    <div class="form-box">
        <h1 class="page-title">Registrace</h1>

        <?php if ($chyba): ?>
            <div class="alert alert-danger"><?= $chyba ?></div>
        <?php endif; ?>
        <?php if ($uspech): ?>
            <div class="alert alert-success"><?= $uspech ?></div>
        <?php endif; ?>

        <form action="registrace.php" method="POST">
            <div class="form-group">
                <label for="jmeno">Jméno</label>
                <input type="text" id="jmeno" name="jmeno" placeholder="Vaše jméno" required>
            </div>
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="vas@email.cz" required>
            </div>
            <div class="form-group">
                <label for="heslo">Heslo</label>
                <input type="password" id="heslo" name="heslo" placeholder="Min. 6 znaků" required>
            </div>
            <div class="form-group">
                <label for="heslo2">Heslo znovu</label>
                <input type="password" id="heslo2" name="heslo2" placeholder="Zopakujte heslo" required>
            </div>
            <button type="submit" class="btn-primary btn-full">Registrovat se</button>
        </form>

        <p class="form-link">Máte účet? <a href="prihlasit.php">Přihlaste se</a></p>
    </div>
</main>

<footer class="footer">
    <p>© 2025 glam.cz – Váš makeup e-shop</p>
</footer>
<script src="js/script.js"></script>
</body>
</html>
