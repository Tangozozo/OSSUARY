<?php
session_start();
require __DIR__.'/db.php';
function e($s){return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');}
function eur($n){return number_format((int)$n, 0, ',', ' ').' €';}
function csrf(){return $_SESSION['t'] ??= bin2hex(random_bytes(16));}
function field(){return '<input type="hidden" name="t" value="'.csrf().'">';}
function check(){if(!hash_equals(csrf(), $_POST['t'] ?? '')){http_response_code(400);exit('Jeton de sécurité invalide.');}}
function flash($m=null){if($m!==null){$_SESSION['f']=$m;return;} $x=$_SESSION['f'] ?? ''; unset($_SESSION['f']); return $x;}
function go($u){header('Location: '.$u);exit;}
function is_admin(){return !empty($_SESSION['admin']);}
function cart_count(){return array_sum($_SESSION['cart'] ?? []);}
function plate($p){
  if (!empty($p['image'])) return '<div class="plate has-img"><img src="img/'.e($p['image']).'" alt="'.e($p['name']).'" loading="lazy"></div>';
  return '<div class="plate"><i>'.e($p['season']).'</i><b>'.e($p['season']).'</b></div>';
}
function top($title, $page=''){
  $n = cart_count();
  echo '<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"><title>'.e($title).' — OSSUARY</title>'
  .'<link href="https://fonts.googleapis.com/css2?family=Archivo:wght@300;400;600&family=Cormorant+Garamond:ital,wght@1,300&display=swap" rel="stylesheet">'
  .'<link rel="stylesheet" href="css/style.css"></head><body><header><a class="logo" href="index.php">OSSUARY</a><nav>'
  .'<a href="index.php"'.($page==='archive'?' aria-current="page"':'').'>Archive</a>'
  .'<a href="cart.php"'.($page==='cart'?' aria-current="page"':'').'>Panier ('.$n.')</a>'
  .'<a href="admin.php"'.($page==='admin'?' aria-current="page"':'').'>Admin</a></nav></header><main>';
  if ($m = flash()) echo '<p class="flash" role="status">'.e($m).'</p>';
}
function bottom(){echo '</main><footer>OSSUARY est une marque fictive créée pour un projet de portfolio. Aucune commande n’est réelle.</footer></body></html>';}
