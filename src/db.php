<?php
// Pour MySQL : new PDO('mysql:host=localhost;dbname=ossuary;charset=utf8mb4', 'user', 'pass')
// et remplacer AUTOINCREMENT par AUTO_INCREMENT dans database/schema.sql.
$pdo = new PDO('sqlite:'.__DIR__.'/../database/ossuary.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$pdo->exec('PRAGMA foreign_keys = ON');
