<?php
require '../db.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("SELECT id, name, price FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$product = $res->fetch_assoc();
if (!$product) { header("Location: index.php"); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    if ($name === '' || $price === '') {
        $errors[] = 'All fields are required.';
    } elseif (!is_numeric($price)) {
        $errors[] = 'Price must be a number.';
    } else {
        $u = $mysqli->prepare("UPDATE products SET name = ?, price = ? WHERE id = ?");
        $u->bind_param("sdi", $name, $price, $id);
        $u->execute();
        header("Location: index.php");
        exit;
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Product</title><link rel="stylesheet" href="../assets/css/styles.css"></head>
<body>
  <div class="container">
    <h1>Edit Product</h1>
    <?php if ($errors): ?><div class="errors"><?php foreach($errors as $err) echo '<div>'.e($err).'</div>'; ?></div><?php endif; ?>
    <form method="post">
      <label>Name<br><input type="text" name="name" value="<?php echo e($product['name']); ?>"></label><br><br>
      <label>Price<br><input type="text" name="price" value="<?php echo e($product['price']); ?>"></label><br><br>
      <button class="btn" type="submit">Update</button>
    </form>
    <p><a href="index.php">Back to list</a></p>
  </div>
</body>
</html>