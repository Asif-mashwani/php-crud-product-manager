<?php
require '../db.php';
$stmt = $mysqli->prepare("SELECT id, name, price FROM products ORDER BY id DESC");
$stmt->execute();
$result = $stmt->get_result();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Products - Admin</title>
  <link rel="stylesheet" href="../assets/css/styles.css">
</head>
<body>
  <div class="container">
    <h1>Products</h1>
    <p><a class="btn" href="create.php">Add Product</a></p>
    <table class="table">
      <thead><tr><th>ID</th><th>Name</th><th>Price</th><th>Actions</th></tr></thead>
      <tbody>
      <?php while($p = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo e($p['id']); ?></td>
          <td><?php echo e($p['name']); ?></td>
          <td><?php echo e($p['price']); ?></td>
          <td>
            <a href="edit.php?id=<?php echo $p['id']; ?>">Edit</a> |
            <a href="delete.php?id=<?php echo $p['id']; ?>" onclick="return confirm('Delete this product?')">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>