<?php
require __DIR__.'/../src/helpers.php';
$st = $pdo->prepare('SELECT * FROM products WHERE id = ?'); $st->execute([(int)($_GET['id'] ?? 0)]); $p = $st->fetch();
if (!$p) { http_response_code(404); top('Introuvable'); echo '<p class="empty">Cette pièce n’existe pas ou a été retirée. <a href="index.php">Retour à l’archive</a></p>'; bottom(); exit; }
top($p['name']); ?>
<p><a class="back" href="index.php">Retour à l’archive</a></p>
<div class="detail"><?= plate($p) ?><div>
  <span class="ed"><?= e($p['season']) ?>, <?= e($p['category']) ?></span>
  <h1><?= e($p['name']) ?></h1><p><?= e($p['description']) ?></p>
  <p class="ed"><?= $p['stock'] ? 'Reste '.(int)$p['stock'].' exemplaires sur '.(int)$p['total'] : 'Série épuisée' ?></p>
  <p><?= eur($p['price']) ?></p>
  <form method="post" action="cart.php"><?= field() ?>
    <input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
    <div class="sizes" role="group" aria-label="Taille"><?php foreach (['S','M','L','XL'] as $i=>$s): ?>
      <label><input type="radio" name="size" value="<?= $s ?>" <?= $i===0?'required':'' ?>><span><?= $s ?></span></label><?php endforeach; ?></div>
    <button class="cta" <?= $p['stock'] ? '' : 'disabled' ?>>Ajouter au panier</button>
  </form></div></div>
<?php bottom();
