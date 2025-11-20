<?php
// cart.php - zobrazení, úprava košíku
session_start();
require 'db.php';

// odstranění položky
if (isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];
    if (isset($_SESSION['cart'][$id])) unset($_SESSION['cart'][$id]);
    header('Location: cart.php'); exit;
}
// vyprázdnit
if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header('Location: cart.php'); exit;
}

$cart = $_SESSION['cart'] ?? [];
$products = [];
$total = 0;
if ($cart) {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $res = mysqli_query($mysqli, "SELECT * FROM produkt WHERE id IN ($ids)");
    while ($row = mysqli_fetch_assoc($res)) {
        $row['mnozstvi'] = $cart[$row['id']];
        $row['celkem'] = $row['mnozstvi'] * $row['cena'];
        $total += $row['celkem'];
        $products[] = $row;
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Košík</title></head><body>
<h1>Košík</h1>
<p><a href="index.php">Zpět na produkty</a></p>

<?php if (!$products): ?>
  <p>Košík je prázdný.</p>
<?php else: ?>
  <table border="1" cellpadding="6"><tr><th>Název</th><th>Množství</th><th>Cena</th><th>Celkem</th><th>Akce</th></tr>
  <?php foreach ($products as $p): ?>
    <tr>
      <td><?php echo htmlspecialchars($p['nazev']); ?></td>
      <td><?php echo $p['mnozstvi']; ?></td>
      <td><?php echo number_format($p['cena'],2,',',' '); ?></td>
      <td><?php echo number_format($p['celkem'],2,',',' '); ?></td>
      <td><a href="cart.php?remove=<?php echo $p['id']; ?>">Odstranit</a></td>
    </tr>
  <?php endforeach; ?>
  </table>
  <p>Celkem: <?php echo number_format($total,2,',',' '); ?> Kč</p>
  <p><a href="cart.php?clear=1">Vyprázdnit košík</a></p>
  <p><a href="checkout.php">Objednat</a></p>
<?php endif; ?>
</body></html>