<?php
require __DIR__.'/../src/helpers.php';
$cart = &$_SESSION['cart']; $cart = $cart ?? [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  check();
  $a = $_POST['action'] ?? '';
  if ($a === 'add') {
    $id = (int)($_POST['id'] ?? 0); $size = $_POST['size'] ?? '';
    $st = $pdo->prepare('SELECT stock FROM products WHERE id = ?'); $st->execute([$id]); $stock = $st->fetchColumn();
    if ($stock === false || !in_array($size, ['S','M','L','XL'], true)) go('index.php');
    $k = $id.':'.$size;
    if (($cart[$k] ?? 0) + 1 > $stock) flash('Stock insuffisant pour cette pièce.');
    else { $cart[$k] = ($cart[$k] ?? 0) + 1; flash('Ajouté au panier.'); }
    go('cart.php');
  }
  if ($a === 'remove') { unset($cart[$_POST['k'] ?? '']); go('cart.php'); }
}
$rows = []; $total = 0;
foreach ($cart as $k => $q) {
  [$id, $size] = explode(':', $k);
  $st = $pdo->prepare('SELECT * FROM products WHERE id = ?'); $st->execute([(int)$id]);
  if ($p = $st->fetch()) { $rows[] = [$k, $p, $size, $q]; $total += $p['price'] * $q; }
}
top('Panier', 'cart'); ?>
<h1 style="font-weight:300;padding-top:2.5rem">Panier</h1>
<?php if (!$rows): ?><p class="empty">Ton panier est vide. <a href="index.php">Parcourir l’archive</a></p>
<?php else: ?><div class="wrap"><table><tr><th>Pièce</th><th>Taille</th><th>Qté</th><th>Prix</th><th></th></tr>
<?php foreach ($rows as [$k, $p, $size, $q]): ?><tr><td><?= e($p['name']) ?></td><td><?= e($size) ?></td><td><?= (int)$q ?></td><td><?= eur($p['price']*$q) ?></td>
<td><form method="post" class="inline"><?= field() ?><input type="hidden" name="action" value="remove"><input type="hidden" name="k" value="<?= e($k) ?>"><button>Retirer</button></form></td></tr><?php endforeach; ?></table></div>
<form method="post" action="checkout.php" class="adm"><?= field() ?>
  <label>E-mail de confirmation<input type="email" name="email" required autocomplete="email"></label>
  <div style="align-self:end"><button class="cta">Valider la commande (<?= eur($total) ?>)</button></div></form>
<?php endif; bottom();
