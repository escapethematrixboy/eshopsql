<?php
// admin.php - přehled objednávek + změna stavu
require 'db.php';

// změna stavu
if (isset($_POST['change'])) {
    $id = (int)$_POST['id'];
    $stav = mysqli_real_escape_string($mysqli, $_POST['stav']);
    mysqli_query($mysqli, "UPDATE objednavka SET stav='$stav' WHERE id=$id");
    header('Location: admin.php'); exit;
}

$res = mysqli_query($mysqli, 'SELECT o.*, z.jmeno FROM objednavka o JOIN zakaznik z ON z.id = o.id_zakaznik ORDER BY o.datum DESC');
$orders = [];
while ($row = mysqli_fetch_assoc($res)) $orders[] = $row;
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin - objednávky</title></head><body>
<h1>Admin - objednávky</h1>
<p><a href="index.php">Front</a></p>
<table border="1" cellpadding="6">
<tr><th>ID</th><th>Zákazník</th><th>Datum</th><th>Stav</th><th>Celkem</th><th>Akce</th></tr>
<?php foreach ($orders as $o): 
    // spočítat celkovou cenu
    $res2 = mysqli_query($mysqli, 'SELECT SUM(mnozstvi * cena) AS celkem FROM polozka_objednavky WHERE id_objednavky = ' . $o['id']);
    $sum = mysqli_fetch_assoc($res2)['celkem'] ?? 0;
?>
<tr>
  <td><?php echo $o['id']; ?></td>
  <td><?php echo htmlspecialchars($o['jmeno']); ?></td>
  <td><?php echo $o['datum']; ?></td>
  <td><?php echo $o['stav']; ?></td>
  <td><?php echo number_format($sum,2,',',' '); ?> Kč</td>
  <td>
    <form method="post" style="display:inline">
      <input type="hidden" name="id" value="<?php echo $o['id']; ?>">
      <select name="stav">
        <option value="nova" <?php if($o['stav']=='nova') echo 'selected'; ?>>nová</option>
        <option value="vyřízená" <?php if($o['stav']=='vyřízená') echo 'selected'; ?>>vyřízená</option>
        <option value="zrušená" <?php if($o['stav']=='zrušená') echo 'selected'; ?>>zrušená</option>
      </select>
      <button type="submit" name="change">Uložit</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</table>
</body></html>