<?php
require __DIR__.'/../src/helpers.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') go('cart.php');
check();
$cart = $_SESSION['cart'] ?? []; $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
if (!$cart || !$email) { flash('Panier vide ou e-mail invalide.'); go('cart.php'); }
try {
  $pdo->beginTransaction();
  $total = 0; $lines = [];
  foreach ($cart as $k => $q) {
    [$id, $size] = explode(':', $k);
    $st = $pdo->prepare('SELECT price FROM products WHERE id = ?'); $st->execute([(int)$id]); $price = $st->fetchColumn();
    if ($price === false) throw new Exception('Une pièce n’existe plus.');
    // décrément atomique : échoue si le stock est insuffisant
    $up = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?');
    $up->execute([$q, (int)$id, $q]);
    if ($up->rowCount() !== 1) throw new Exception('Stock insuffisant, une pièce vient de partir.');
    $total += $price * $q; $lines[] = [(int)$id, $size, $q, $price];
  }
  $pdo->prepare('INSERT INTO orders(email,total) VALUES(?,?)')->execute([$email, $total]);
  $oid = $pdo->lastInsertId();
  $ins = $pdo->prepare('INSERT INTO order_items(order_id,product_id,size,qty,unit_price) VALUES(?,?,?,?,?)');
  foreach ($lines as $l) $ins->execute([$oid, ...$l]);
  $pdo->commit();
  $_SESSION['cart'] = [];
  flash("Commande n°$oid validée (simulation), total ".eur($total).'.');
  go('index.php');
} catch (Exception $ex) {
  if ($pdo->inTransaction()) $pdo->rollBack();
  flash($ex->getMessage()); go('cart.php');
}
