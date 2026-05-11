<?php
// ============================================
// Stránka košíku
// ============================================

session_start();
require_once 'config.php';

$kosik = $_SESSION['kosik'] ?? [];
$celkem = 0;
foreach ($kosik as $pol) {
    $celkem += $pol['cena'] * $pol['mnozstvi'];
}

$pocetKosik = array_sum(array_column($kosik, 'mnozstvi'));
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Košík – glam.cz</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header">
    <a href="index.php" class="logo">glam<span>.</span>cz</a>
    <nav class="nav-links">
        <?php if (!empty($_SESSION['uzivatel'])): ?>
            <span>Ahoj, <?= htmlspecialchars($_SESSION['uzivatel']['jmeno']) ?>!</span>
            <a href="odhlasit.php">Odhlásit</a>
        <?php else: ?>
            <a href="prihlasit.php">Přihlásit</a>
            <a href="registrace.php">Registrace</a>
        <?php endif; ?>
        <a href="kosik.php" class="cart-btn">
            🛍️ Košík
            <?php if ($pocetKosik > 0): ?>
                <span class="cart-badge"><?= $pocetKosik ?></span>
            <?php endif; ?>
        </a>
    </nav>
</header>

<main class="container">
    <h1 class="page-title">Váš košík</h1>

    <?php if (empty($kosik)): ?>
        <div class="empty-cart">
            <p>Košík je prázdný.</p>
            <a href="index.php" class="btn-primary">Zpět na produkty</a>
        </div>
    <?php else: ?>

        <table class="cart-table">
            <thead>
                <tr>
                    <th>Produkt</th>
                    <th>Cena/ks</th>
                    <th>Množství</th>
                    <th>Mezisoučet</th>
                    <th>Akce</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kosik as $pol): ?>
                <tr>
                    <td>
                        <span class="cart-emoji"><?= htmlspecialchars($pol['emoji']) ?></span>
                        <?= htmlspecialchars($pol['nazev']) ?>
                    </td>
                    <td><?= number_format($pol['cena'], 0, ',', ' ') ?> Kč</td>
                    <td>
                        <form action="kosik_akce.php" method="POST" class="qty-form">
                            <input type="hidden" name="akce" value="zmenit">
                            <input type="hidden" name="produkt_id" value="<?= (int)$pol['id'] ?>">
                            <input type="number" name="mnozstvi" value="<?= (int)$pol['mnozstvi'] ?>" min="0" max="99" class="qty-input">
                            <button type="submit" class="btn-small">Uložit</button>
                        </form>
                    </td>
                    <td><?= number_format($pol['cena'] * $pol['mnozstvi'], 0, ',', ' ') ?> Kč</td>
                    <td>
                        <form action="kosik_akce.php" method="POST">
                            <input type="hidden" name="akce" value="odebrat">
                            <input type="hidden" name="produkt_id" value="<?= (int)$pol['id'] ?>">
                            <button type="submit" class="btn-danger">Odebrat</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3"><strong>Celkem:</strong></td>
                    <td colspan="2"><strong><?= number_format($celkem, 0, ',', ' ') ?> Kč</strong></td>
                </tr>
            </tfoot>
        </table>

        <div class="cart-actions">
            <a href="index.php" class="btn-secondary">← Pokračovat v nákupu</a>
            <form action="kosik_akce.php" method="POST">
                <input type="hidden" name="akce" value="objednat">
                <button type="submit" class="btn-primary">Objednat</button>
            </form>
        </div>

    <?php endif; ?>
</main>

<footer class="footer">
    <p>© 2025 glam.cz – Váš makeup e-shop</p>
</footer>

</body>
</html>
