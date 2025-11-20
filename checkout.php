<?php
// checkout.php - formulář a uložení objednávky
session_start();
require 'db.php';

$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    header('Location: index.php'); exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jmeno = mysqli_real_escape_string($mysqli, trim($_POST['jmeno']));
    $email = mysqli_real_escape_string($mysqli, trim($_POST['email']));
    $adresa = mysqli_real_escape_string($mysqli, trim($_POST['adresa']));
    if (!$jmeno || !$email) $error = 'Vyplň jméno a email.';
    else {
        // uložit zákazníka
        mysqli_query($mysqli, "INSERT INTO zakaznik (jmeno,email,adresa) VALUES ('$jmeno','$email','$adresa')");
        $id_zak = mysqli_insert_id($mysqli);
        // vytvořit objednávku
        mysqli_query($mysqli, "INSERT INTO objednavka (id_zakaznik, stav) VALUES ($id_zak, 'nova')");
        $id_obj = mysqli_insert_id($mysqli);
        // položky
        $ids = implode(',', array_map('intval', array_keys($cart)));
        $res = mysqli_query($mysqli, "SELECT * FROM produkt WHERE id IN ($ids)");
        while ($p = mysqli_fetch_assoc($res)) {
            $mno = (int)$cart[$p['id']];
            $cena = $p['cena'];
            mysqli_query($mysqli, "INSERT INTO polozka_objednavky (id_objednavky, id_produktu, mnozstvi, cena) VALUES ($id_obj, {$p['id']}, $mno, $cena)");
        }
        unset($_SESSION['cart']);
        header('Location: index.php'); exit;
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Objednávka</title></head><body>
<h1>Objednávka</h1>
<p><a href="cart.php">Zpět do košíku</a></p>
<?php if ($error) echo '<p style="color:red">'.htmlspecialchars($error).'</p>'; ?>
<form method="post">
  Jméno:<br><input type="text" name="jmeno"><br>
  Email:<br><input type="email" name="email"><br>
  Adresa:<br><textarea name="adresa"></textarea><br><br>
  <button type="submit">Odeslat objednávku</button>
</form>
</body></html>