<?php
require __DIR__.'/../src/helpers.php';
$cat = $_GET['cat'] ?? ''; $season = $_GET['season'] ?? ''; $sort = $_GET['sort'] ?? '';
$sql = 'SELECT * FROM products WHERE 1=1'; $args = [];
if ($cat !== '')    { $sql .= ' AND category = ?'; $args[] = $cat; }
if ($season !== '') { $sql .= ' AND season = ?';   $args[] = $season; }
$sql .= ['asc'=>' ORDER BY price ASC', 'desc'=>' ORDER BY price DESC'][$sort] ?? ' ORDER BY season, id';
$st = $pdo->prepare($sql); $st->execute($args); $list = $st->fetchAll();
$cats = $pdo->query('SELECT DISTINCT category FROM products ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);
$seasons = $pdo->query('SELECT DISTINCT season FROM products ORDER BY season')->fetchAll(PDO::FETCH_COLUMN);
top('Archive', 'archive'); ?>
<section class="hero"><p>Pièces d’archive, séries closes. Quand c’est fini, c’est fini.</p><h1 class="mark">OSSUARY</h1></section>
<form class="bar" method="get">
  <a class="btn" href="index.php"<?= $cat===''?' aria-current="page"':'' ?>>Tout</a>
  <?php foreach ($cats as $c): ?><a class="btn" href="?cat=<?= urlencode($c) ?>"<?= $cat===$c?' aria-current="page"':'' ?>><?= e($c) ?></a><?php endforeach; ?>
  <input type="hidden" name="cat" value="<?= e($cat) ?>">
  <select name="season" aria-label="Saison" onchange="this.form.submit()"><option value="">Toutes les saisons</option>
    <?php foreach ($seasons as $s): ?><option <?= $season===$s?'selected':'' ?>><?= e($s) ?></option><?php endforeach; ?></select>
  <select name="sort" aria-label="Tri" onchange="this.form.submit()"><option value="">Par saison</option>
    <option value="asc" <?= $sort==='asc'?'selected':'' ?>>Prix croissant</option><option value="desc" <?= $sort==='desc'?'selected':'' ?>>Prix décroissant</option></select>
  <span class="count"><?= count($list) ?> pièce<?= count($list)>1?'s':'' ?></span>
</form>
<?php if (!$list): ?><p class="empty">Aucune pièce ne correspond à ces filtres. Choisis une autre catégorie ou une autre saison.</p>
<?php else: ?><div class="grid"><?php foreach ($list as $p): ?>
  <a class="card" href="piece.php?id=<?= (int)$p['id'] ?>"><?= plate($p) ?><h3><?= e($p['name']) ?></h3>
  <small><?= eur($p['price']) ?> · <?= $p['stock'] ? (int)$p['stock'].' sur '.(int)$p['total'] : '<span class="sold">Épuisé</span>' ?></small></a>
<?php endforeach; ?></div><?php endif; bottom();
