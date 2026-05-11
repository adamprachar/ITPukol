<?php
// ============================================
// Hlavní stránka - výpis produktů
// ============================================

session_start();
require_once 'config.php';

$pdo = pripojDB();

// Načtení kategorií
$stmtKat = $pdo->query("SELECT * FROM kategorie");
$kategorie = $stmtKat->fetchAll();

// Filtr dle kategorie
$filtKat = null;
if (!empty($_GET['kategorie'])) {
    $filtKat = htmlspecialchars($_GET['kategorie']);
}

// Načtení produktů (s Prepared Statement)
if ($filtKat) {
    $stmt = $pdo->prepare("
        SELECT p.*, k.nazev AS kat_nazev, k.slug AS kat_slug
        FROM produkty p
        JOIN kategorie k ON p.kategorie_id = k.id
        WHERE k.slug = :slug
        ORDER BY p.nazev
    ");
    $stmt->execute([':slug' => $filtKat]);
} else {
    $stmt = $pdo->query("
        SELECT p.*, k.nazev AS kat_nazev, k.slug AS kat_slug
        FROM produkty p
        JOIN kategorie k ON p.kategorie_id = k.id
        ORDER BY p.nazev
    ");
}
$produkty = $stmt->fetchAll();

// Počet položek v košíku
$pocetKosik = 0;
if (!empty($_SESSION['kosik'])) {
    foreach ($_SESSION['kosik'] as $pol) {
        $pocetKosik += $pol['mnozstvi'];
    }
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>glam.cz – Makeup e-shop</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header">
    <div class="logo">glam<span>.</span>cz</div>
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
    <h1 class="page-title">Naše produkty</h1>

    <!-- Filtry -->
    <div class="filters">
        <a href="index.php" class="filter-btn <?= !$filtKat ? 'active' : '' ?>">Vše</a>
        <?php foreach ($kategorie as $kat): ?>
            <a href="?kategorie=<?= htmlspecialchars($kat['slug']) ?>"
               class="filter-btn <?= $filtKat === $kat['slug'] ? 'active' : '' ?>">
                <?= htmlspecialchars($kat['nazev']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Produkty -->
    <div class="products-grid">
        <?php if (empty($produkty)): ?>
            <p class="empty-msg">Žádné produkty nenalezeny.</p>
        <?php else: ?>
            <?php foreach ($produkty as $p): ?>
                <div class="product-card">
                    <div class="product-emoji"><?= htmlspecialchars($p['emoji']) ?></div>
                    <div class="product-info">
                        <span class="product-category"><?= htmlspecialchars($p['kat_nazev']) ?></span>
                        <h2 class="product-name"><?= htmlspecialchars($p['nazev']) ?></h2>
                        <p class="product-brand"><?= htmlspecialchars($p['znacka']) ?></p>
                        <p class="product-desc"><?= htmlspecialchars($p['popis']) ?></p>
                        <div class="product-bottom">
                            <span class="product-price"><?= number_format($p['cena'], 0, ',', ' ') ?> Kč</span>
                            <form action="kosik_akce.php" method="POST">
                                <input type="hidden" name="akce" value="pridat">
                                <input type="hidden" name="produkt_id" value="<?= (int)$p['id'] ?>">
                                <button type="submit" class="add-btn">+ Do košíku</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<footer class="footer">
    <p>© 2025 glam.cz – Váš makeup e-shop</p>
</footer>
<script src="js/script.js"></script>
</body>
</html>
