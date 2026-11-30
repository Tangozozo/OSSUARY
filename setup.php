<?php
// Usage : php setup.php  (crée la base, les pièces et le compte admin)
$file = __DIR__.'/database/ossuary.sqlite';
if (file_exists($file)) unlink($file);
$db = new PDO('sqlite:'.$file);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec(file_get_contents(__DIR__.'/database/schema.sql'));
$items = [
 ['Parka cirée Poussière','Vestes','FW21',1480,12,40,'Coton enduit à la cire, coupe oversize, capuche conique. Teinte cendre passée à la main.'],
 ['Cargo drapé Os','Pantalons','FW21',690,8,30,'Entrejambe bas, jambes effilées, poches plaquées. Gabardine épaisse, finitions brutes.'],
 ['Débardeur déchiré Néant','Hauts','SS22',320,20,60,'Jersey de coton lourd, encolure asymétrique, bords laissés francs.'],
 ['Bottes plateforme Calcaire','Chaussures','SS22',920,5,25,'Cuir pleine fleur, semelle compensée de 9 cm, fermeture latérale.'],
 ['Manteau long Cendre','Vestes','FW23',1950,3,15,'Laine feutrée, épaules tombantes, longueur mollet. Fermeture cachée sous le revers.'],
 ['Pull maille ouverte Fossile','Hauts','FW23',540,0,35,'Mohair et laine, trous de maille irréguliers, manches trop longues.'],
 ['Jean tailladé Crypte','Pantalons','SS24',610,14,50,'Denim noir délavé, coupe cigarette, entailles aux genoux faites à la lame.'],
 ['Sac sangle Reliquaire','Accessoires','SS24',430,9,45,'Cuir brut, une seule poche, sangle réglable. Sans logo, sans doublure.'],
];
$st = $db->prepare('INSERT INTO products(name,category,season,price,stock,total,description) VALUES(?,?,?,?,?,?,?)');
foreach ($items as $i) $st->execute($i);
$img = ['Parka cirée Poussière'=>'parka.jpg','Cargo drapé Os'=>'cargo.jpg','Débardeur déchiré Néant'=>'debardeur.jpg','Bottes plateforme Calcaire'=>'bottes.jpg',
        'Manteau long Cendre'=>'manteau.jpg','Pull maille ouverte Fossile'=>'pull.jpg','Jean tailladé Crypte'=>'jean.jpg','Sac sangle Reliquaire'=>'sac.jpg'];
$u = $db->prepare('UPDATE products SET image = ? WHERE name = ?');
foreach ($img as $n => $f) $u->execute([$f, $n]);
$db->prepare('INSERT INTO users(email,password_hash) VALUES(?,?)')
   ->execute(['admin@ossuary.test', password_hash('ossuary', PASSWORD_DEFAULT)]);
echo "Base créée. Admin : admin@ossuary.test / ossuary\n";
