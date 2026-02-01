<?php
$mysqli = new mysqli("localhost","root","","products_db");
if ($mysqli->connect_errno) {
    die("DB connection failed: " . $mysqli->connect_error);
}
function e($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>