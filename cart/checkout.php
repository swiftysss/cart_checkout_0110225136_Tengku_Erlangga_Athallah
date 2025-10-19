<?php
// Ambil data dari form
$title = $_POST['title'] ?? '';
$size = $_POST['size'] ?? '';
$qty = $_POST['qty'] ?? '';
$name = $_POST['name'] ?? '';
$address = $_POST['address'] ?? '';
$payment = $_POST['payment'] ?? '';

// Perhitungan sederhana
$price = 20.00;
$total = $qty * $price;
$shipping = 2.20;
$tax = 1.40;
$grand_total = $total + $shipping + $tax;
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout Success</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #fafafa; }
    header, footer { background-color: #eaeaea; padding: 10px 30px; }
    header nav a, footer a { margin-right: 15px; color: #0073e6; text-decoration: none; }
    header nav a:hover { text-decoration: underline; }
    .container { width: 90%; margin: 20px auto; display: flex; justify-content: space-between; }
    .content { width: 65%; background: white; padding: 20px; border-radius: 6px; }
    .summary { width: 30%; background: #f0f0f0; padding: 20px; border-radius: 6px; }
    h2 { color: #0073e6; }
    .info p { margin: 5px 0; }
    .summary h3 { border-bottom: 1px solid #ccc; padding-bottom: 10px; }
    .summary p { margin: 8px 0; }
    input[type=text] { width: 100%; padding: 5px; margin-bottom: 10px; }
    button { width: 100%; padding: 10px; background: #0073e6; color: white; border: none; border-radius: 6px; cursor: pointer; }
    button:hover { background: #005bb5; }
    footer { display: flex; justify-content: space-between; align-items: center; margin-top: 50px; }
    footer input[type=email] { padding: 5px; width: 200px; }
    footer button { padding: 6px 12px; }
  </style>
</head>
<body>

  <header>
    <nav>
      <strong>angga shop</strong> |
      <a href="#">Category 1</a>
      <a href="#">Category 2</a>
      <a href="#">Category 3</a>
      <span style="float:right;">🛒 Cart (<?= htmlspecialchars($qty) ?>)</span>
    </nav>
  </header>

  <div class="container">
    <div class="content">
      <h2>✅ Thank you, <?= htmlspecialchars($name) ?>!</h2>
      <p>Your order is confirmed.</p>
      <p>We’ve accepted your order and we’re getting it ready.</p>
      <hr>

      <h3>Customer Information</h3>
      <div class="info">
        <p><strong>Product:</strong> <?= htmlspecialchars($title) ?> (Size: <?= htmlspecialchars($size) ?>)</p>
        <p><strong>Quantity:</strong> <?= htmlspecialchars($qty) ?></p>
        <p><strong>Total Amount:</strong> $<?= number_format($total, 2) ?></p>
        <p><strong>Payment Method:</strong> <?= htmlspecialchars($payment) ?></p>
        <p><strong>Shipping Address:</strong><br><?= htmlspecialchars($address) ?></p>
      </div>
    </div>

    <div class="summary">
      <h3>Summary (<?= htmlspecialchars($qty) ?> item)</h3>
      <p>Subtotal: $<?= number_format($total, 2) ?></p>
      <p>Shipping: $<?= number_format($shipping, 2) ?></p>
      <p>Est. Taxes: $<?= number_format($tax, 2) ?></p>
      <hr>
      <p><strong>Total: $<?= number_format($grand_total, 2) ?></strong></p>
      <button onclick="window.print()">Print Receipt</button>
    </div>
  </div>

  <footer>
    <div>
      Site Name —
      <a href="#">Category X</a>
      <a href="#">Category Y</a>
      <a href="#">Category Z</a>
    </div>
    <div>
      Stay In Touch! Join our Newsletter:
      <input type="email" placeholder="Enter Email">
      <button>Subscribe</button>
    </div>
  </footer>

</body>
</html>
