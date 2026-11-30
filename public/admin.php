<?php
require __DIR__.'/../src/helpers.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  check(); $a = $_POST['action'] ?? '';
  if ($a === 'login') {
    $st = $pdo->prepare('SELECT * FROM users WHERE email = ?'); $st->execute([trim($_POST['email'] ?? '')]); $u = $st->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) { session_regenerate_id(true); $_SESSION['admin'] = true; }
    else flash('Identifiants incorrects.');
    go('admin.php');
  }
  if (!is_admin()) go('admin.php');
  if ($a === 'logout') { $_SESSION['admin'] = false; go('index.php'); }
  if ($a === 'add') {
    $stock = max(0, (int)$_POST['stock']); $price = (int)$_POST['price']; $img = null;
    if (!empty($_FILES['image']['tmp_name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
      $mime = (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['image']['tmp_name']);
      $ext = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime] ?? null;
      if ($ext && $_FILES['image']['size'] < 3*1024*1024) {
        @mkdir(__DIR__.'/img/uploads', 0755, true);
        $img = 'uploads/'.bin2hex(random_bytes(8)).'.'.$ext;
        move_uploaded_file($_FILES['image']['tmp_name'], __DIR__.'/img/'.$img);
      }
    }
    if (trim($_POST['name']) === '' || $price < 1) flash('Nom et prix valides requis.');
    else { $pdo->prepare('INSERT INTO products(name,category,season,price,stock,total,description,image) VALUES(?,?,?,?,?,?,?,?)')
      ->execute([trim($_POST['name']), $_POST['cat'], strtoupper(trim($_POST['season'])), $price, $stock, $stock, trim($_POST['desc']), $img]); flash('Pièce publiée.'); }
    go('admin.php');
  }
  if ($a === 'stock') {
    $pdo->prepare('UPDATE products SET stock = ?, total = MAX(total, ?) WHERE id = ?')->execute([max(0,(int)$_POST['stock']), max(0,(int)$_POST['stock']), (int)$_POST['id']]);
    flash('Stock mis à jour.'); go('admin.php');
  }
  if ($a === 'delete') {
    try { $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([(int)$_POST['id']]); flash('Pièce supprimée.'); }
    catch (PDOException $e) { flash('Pièce déjà commandée : mets son stock à 0 au lieu de la supprimer.'); }
    go('admin.php');
  }
}
top('Administration', 'admin'); echo '<h1 style="font-weight:300;padding-top:2.5rem">Administration</h1>';
if (!is_admin()): ?>
<form method="post" class="adm"><?= field() ?><input type="hidden" name="action" value="login">
  <label>E-mail<input type="email" name="email" required></label><label>Mot de passe<input type="password" name="password" required></label>
  <div style="align-self:end"><button class="cta">Se connecter</button></div></form>
<p class="empty">Démo : admin@ossuary.test / ossuary</p>
<?php else:
$products = $pdo->query('SELECT * FROM products ORDER BY season, id')->fetchAll();
$orders = $pdo->query('SELECT * FROM orders ORDER BY id DESC LIMIT 20')->fetchAll(); ?>
<form method="post" class="adm" enctype="multipart/form-data"><?= field() ?><input type="hidden" name="action" value="add">
  <label>Nom<input name="name" required></label>
  <label>Catégorie<select name="cat"><?php foreach (['Vestes','Hauts','Pantalons','Chaussures','Accessoires'] as $c) echo '<option>'.$c.'</option>'; ?></select></label>
  <label>Saison<input name="season" placeholder="FW25" required></label><label>Prix (€)<input name="price" type="number" min="1" required></label>
  <label>Stock<input name="stock" type="number" min="0" required></label>
  <label>Photo (optionnel)<input type="file" name="image" accept="image/jpeg,image/png,image/webp"></label>
  <label class="full">Description<textarea name="desc" rows="3" required></textarea></label><div><button class="cta">Publier la pièce</button></div></form>
<div class="wrap"><table><tr><th>Pièce</th><th>Saison</th><th>Stock</th><th></th></tr>
<?php foreach ($products as $p): ?><tr><td><?= e($p['name']) ?></td><td><?= e($p['season']) ?></td>
<td><form method="post" class="inline"><?= field() ?><input type="hidden" name="action" value="stock"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
<input type="number" name="stock" min="0" value="<?= (int)$p['stock'] ?>" style="width:5rem;background:var(--ash);border:1px solid var(--line);padding:.3rem" aria-label="Stock de <?= e($p['name']) ?>"> <button>OK</button></form></td>
<td><form method="post" class="inline"><?= field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button>Supprimer</button></form></td></tr><?php endforeach; ?></table></div>
<h2 style="font-weight:300">Dernières commandes</h2>
<?php if (!$orders): ?><p class="empty">Aucune commande pour le moment.</p><?php else: ?><div class="wrap"><table><tr><th>N°</th><th>E-mail</th><th>Total</th><th>Date</th></tr>
<?php foreach ($orders as $o): ?><tr><td><?= (int)$o['id'] ?></td><td><?= e($o['email']) ?></td><td><?= eur($o['total']) ?></td><td><?= e($o['created_at']) ?></td></tr><?php endforeach; ?></table></div><?php endif; ?>
<form method="post"><?= field() ?><input type="hidden" name="action" value="logout"><button>Se déconnecter</button></form>
<?php endif; bottom();
