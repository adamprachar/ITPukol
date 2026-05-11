<?php
// ============================================
// Akce košíku (přidat, odebrat, změnit množství)
// ============================================

session_start();
require_once 'config.php';

$akce = $_POST['akce'] ?? '';

if ($akce === 'pridat') {
    $id = (int)($_POST['produkt_id'] ?? 0);
    if ($id > 0) {
        $pdo = pripojDB();
        // Ověření že produkt existuje (Prepared Statement)
        $stmt = $pdo->prepare("SELECT id, nazev, cena, emoji FROM produkty WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $produkt = $stmt->fetch();

        if ($produkt) {
            if (!isset($_SESSION['kosik'][$id])) {
                $_SESSION['kosik'][$id] = [
                    'id'       => $produkt['id'],
                    'nazev'    => $produkt['nazev'],
                    'cena'     => $produkt['cena'],
                    'emoji'    => $produkt['emoji'],
                    'mnozstvi' => 1,
                ];
            } else {
                $_SESSION['kosik'][$id]['mnozstvi']++;
            }
        }
    }
    header('Location: index.php');
    exit;
}

if ($akce === 'odebrat') {
    $id = (int)($_POST['produkt_id'] ?? 0);
    if (isset($_SESSION['kosik'][$id])) {
        unset($_SESSION['kosik'][$id]);
    }
    header('Location: kosik.php');
    exit;
}

if ($akce === 'zmenit') {
    $id  = (int)($_POST['produkt_id'] ?? 0);
    $qty = (int)($_POST['mnozstvi'] ?? 0);
    if (isset($_SESSION['kosik'][$id])) {
        if ($qty <= 0) {
            unset($_SESSION['kosik'][$id]);
        } else {
            $_SESSION['kosik'][$id]['mnozstvi'] = $qty;
        }
    }
    header('Location: kosik.php');
    exit;
}

if ($akce === 'objednat') {
    if (empty($_SESSION['uzivatel'])) {
        header('Location: prihlasit.php');
        exit;
    }
    if (!empty($_SESSION['kosik'])) {
        $pdo = pripojDB();

        // Celková cena
        $celkem = 0;
        foreach ($_SESSION['kosik'] as $pol) {
            $celkem += $pol['cena'] * $pol['mnozstvi'];
        }

        // Vložení objednávky
        $stmtObj = $pdo->prepare("INSERT INTO objednavky (uzivatel_id, celkova_cena) VALUES (:uid, :cena)");
        $stmtObj->execute([
            ':uid'  => $_SESSION['uzivatel']['id'],
            ':cena' => $celkem,
        ]);
        $objednavkaId = $pdo->lastInsertId();

        // Vložení položek
        $stmtPol = $pdo->prepare("
            INSERT INTO objednavka_polozky (objednavka_id, produkt_id, mnozstvi, cena_za_kus)
            VALUES (:oid, :pid, :qty, :cena)
        ");
        foreach ($_SESSION['kosik'] as $pol) {
            $stmtPol->execute([
                ':oid'  => $objednavkaId,
                ':pid'  => $pol['id'],
                ':qty'  => $pol['mnozstvi'],
                ':cena' => $pol['cena'],
            ]);
        }

        // Vymazání košíku
        unset($_SESSION['kosik']);
        $_SESSION['zprava'] = 'Objednávka č. ' . $objednavkaId . ' byla úspěšně odeslána! 🎉';
    }
    header('Location: index.php');
    exit;
}

header('Location: index.php');
exit;
