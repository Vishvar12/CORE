<?php
session_start();

define('SQL_HOST', 'localhost');
define('SQL_USER', 'root');
define('SQL_PASS', 'root'); // 'root' pour MAMP, '' pour XAMPP
define('SQL_DBNAME', 'core');

try {
    $sql = new PDO('mysql:dbname='.SQL_DBNAME.';charset=utf8;host='.SQL_HOST, SQL_USER, SQL_PASS);
    $sql->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(Exception $e) {
    die('Erreur : '.$e->getMessage());
}

// Correction du "Deprecated" : on vérifie si $string est null
function h($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}
?>