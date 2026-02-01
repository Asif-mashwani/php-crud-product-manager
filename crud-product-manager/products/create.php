<?php
require '../db.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    if ($name === '' || $price === '') {
        $errors[] = 'All fields are required.';
    } elseif (!is_numeric($price)) {
        $errors[] = 'Price must be a number.';
    } else {
        $stmt = $mysqli->prepare("INSERT INTO products (name, price) VALUES (?, ?)");
        $stmt->bind_param("sd", $name, $price);
        $stmt->execute();
        header("Location: index.php");
        exit;
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Add Product</title><link rel="stylesheet" href="../assets/css/styles.css"></head>
<body>
  <div class="container">
    <h1>Add Product</h1>
    <?php if ($errors): ?><div class="errors"><?php foreach($errors as $err) echo '<div>'.e($err).'</div>'; ?></div><?php endif; ?>
    <form method="post">
      <label>Name<br><input type="text" name="name" value="<?php echo e($_POST['name'] ?? ''); ?>"></label><br><br>
      <label>Price<br><input type="text" name="price" value="<?php echo e($_POST['price'] ?? ''); ?>"></label><br><br>
      <button class="btn" type="submit">Save</button>
    </form>
    <p><a href="index.php">Back to list</a></p>
  </div>
</body>
</html>