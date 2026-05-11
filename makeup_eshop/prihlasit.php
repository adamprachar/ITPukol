<?php
// ============================================
// Přihlášení uživatele
// ============================================

session_start();
require_once 'config.php';

// Pokud je již přihlášen, přesměruj
if (!empty($_SESSION['uzivatel'])) {
    header('Location: index.php');
    exit;
}

$chyba = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $heslo = $_POST['heslo'] ?? '';

    if (empty($email) || empty($heslo)) {
        $chyba = 'Vyplňte e-mail a heslo.';
    } else {
        $pdo = pripojDB();

        // Prepared Statement - ochrana proti SQL injekci
        $stmt = $pdo->prepare("SELECT id, jmeno, email, heslo FROM uzivatele WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $uzivatel = $stmt->fetch();

        // Ověření hesla pomocí password_verify
        if ($uzivatel && password_verify($heslo, $uzivatel['heslo'])) {
            $_SESSION['uzivatel'] = [
                'id'    => $uzivatel['id'],
                'jmeno' => $uzivatel['jmeno'],
                'email' => $uzivatel['email'],
            ];
            header('Location: index.php');
            exit;
        } else {
            $chyba = 'Nesprávný e-mail nebo heslo.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Přihlášení – glam.cz</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header">
    <a href="index.php" class="logo">glam<span>.</span>cz</a>
    <nav class="nav-links">
        <a href="registrace.php">Registrace</a>
        <a href="kosik.php" class="cart-btn">🛍️ Košík</a>
    </nav>
</header>

<main class="container">
    <div class="form-box">
        <h1 class="page-title">Přihlášení</h1>

        <?php if ($chyba): ?>
            <div class="alert alert-danger"><?= $chyba ?></div>
        <?php endif; ?>

        <form action="prihlasit.php" method="POST">
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="vas@email.cz" required>
            </div>
            <div class="form-group">
                <label for="heslo">Heslo</label>
                <input type="password" id="heslo" name="heslo" placeholder="Vaše heslo" required>
            </div>
            <button type="submit" class="btn-primary btn-full">Přihlásit se</button>
        </form>

        <p class="form-link">Nemáte účet? <a href="registrace.php">Zaregistrujte se</a></p>
    </div>
</main>

<footer class="footer">
    <p>© 2025 glam.cz – Váš makeup e-shop</p>
</footer>

</body>
</html>
