<?php
require '../db.php';
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $d = $mysqli->prepare("DELETE FROM products WHERE id = ?");
    $d->bind_param("i", $id);
    $d->execute();
}
header("Location: index.php");
exit;
?>