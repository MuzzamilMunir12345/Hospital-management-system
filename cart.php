<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Cart</title>
  <style>
    body { font-family: Arial; background: #f9f9f9; padding: 20px; }
    h2 { color: #0d6efd; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
    th, td { padding: 12px; border: 1px solid #ddd; text-align: center; }
    th { background: #0d6efd; color: white; }
    .total { margin-top: 20px; font-size: 20px; font-weight: bold; }
  </style>
</head>
<body>

<h2>Your Cart</h2>

<?php if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0): ?>
  <p>No items in cart!</p>
<?php else: ?>
  <table>
    <tr>
      <th>Medicine</th>
      <th>Price</th>
      <th>Quantity</th>
      <th>Subtotal</th>
    </tr>
    <?php
      $total = 0;
      foreach ($_SESSION['cart'] as $item):
        $subtotal = $item['price'] * $item['quantity'];
        $total += $subtotal;
    ?>
    <tr>
      <td><?php echo $item['name']; ?></td>
      <td>Rs. <?php echo $item['price']; ?></td>
      <td><?php echo $item['quantity']; ?></td>
      <td>Rs. <?php echo $subtotal; ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <div class="total">Grand Total: Rs. <?php echo $total; ?></div>
<?php endif; ?>

</body>
</html>
