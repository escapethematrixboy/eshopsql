<?php
// index.php - výpis produktů a přidání do košíku
session_start();
require 'db.php';

// přidat do košíku
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_id'])) {
    $id = (int)$_POST['add_id'];
    $qty = max(1, (int)($_POST['qty'] ?? 1));
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id] += $qty; else $_SESSION['cart'][$id] = $qty;
    header('Location: index.php'); exit;
}

$res = mysqli_query($mysqli, 'SELECT * FROM produkt');
$produkty = [];
while ($row = mysqli_fetch_assoc($res)) $produkty[] = $row;
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>E-shop</title></head><body>
<h1>Produkty</h1>
<p><a href="cart.php">Košík (<?php echo array_sum($_SESSION['cart'] ?? []); ?>)</a> | <a href="admin.php">Admin</a></p>
<div style="display:flex;gap:20px;">
<?php foreach ($produkty as $p): ?>
  <div style="border:1px solid #ccc;padding:10px;width:220px;">
    <img src="<?php echo htmlspecialchars($p['obrazek']); ?>" alt="" style="width:200px;height:150px;object-fit:cover;"><br>
    <strong><?php echo htmlspecialchars($p['nazev']); ?></strong><br>
    <?php echo htmlspecialchars(mb_strimwidth($p['popis'],0,80,'...')); ?><br>
    Cena: <?php echo number_format($p['cena'],2,',',' '); ?> Kč<br>
    <form method="post">
      <input type="hidden" name="add_id" value="<?php echo $p['id']; ?>">
      Množství: <input type="number" name="qty" value="1" min="1" style="width:60px;"><br><br>
      <button type="submit">Přidat do košíku</button>
    </form>
  </div>
<?php endforeach; ?>
</div>
</body></html>
