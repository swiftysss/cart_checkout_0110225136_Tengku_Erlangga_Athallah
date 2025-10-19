<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Cart</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #fafafa; }
    header, footer { background-color: #eaeaea; padding: 10px 30px; }
    header nav a, footer a { margin-right: 15px; color: #0073e6; text-decoration: none; }
    header nav a:hover { text-decoration: underline; }
    .container { width: 90%; margin: 20px auto; display: flex; justify-content: space-between; }
    table { width: 60%; border-collapse: collapse; background: white; }
    th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
    .summary { width: 30%; background: #f0f0f0; padding: 20px; border-radius: 6px; }
    .summary h3 { border-bottom: 1px solid #ccc; padding-bottom: 10px; }
    .summary p { margin: 8px 0; }
    .summary button { width: 100%; padding: 10px; background: #0073e6; color: white; border: none; border-radius: 6px; cursor: pointer; }
    .summary button:hover { background: #005bb5; }
    footer { display: flex; justify-content: space-between; align-items: center; margin-top: 50px; }
    footer input[type=email] { padding: 5px; width: 200px; }
    footer button { padding: 6px 12px; }
    input, select { padding: 5px; width: 95%; }
  </style>
</head>
<body>

  <header>
    <nav>
      <strong>angga shop</strong> |
      <a href="#">Category 1</a>
      <a href="#">Category 2</a>
      <a href="#">Category 3</a>
      <span style="float:right;">🛒 Cart (1)</span>
    </nav>
  </header>

  <form action="checkout.php" method="POST">
    <div class="container">
      <div class="cart">
        <h2>Your Cart</h2>
        <table>
          <tr>
            <th>Item</th>
            <th>Price</th>
            <th>Quantity</th>
          </tr>
          <tr>
            <td>
              <img src="https://via.placeholder.com/80" alt="T-Shirt">
              <br>
              <input type="text" name="title" value="T-Shirt" readonly>
              <br>Size:
              <input type="text" name="size" value="Small" readonly>
            </td>
            <td>$20.00</td>
            <td><input type="number" name="qty" value="1" min="1" style="width:50px;"></td>
          </tr>
          <tr>
            <td colspan="3" style="text-align:right;">Subtotal: <strong>$20.00</strong></td>
          </tr>
        </table>

        <h3>Customer Information</h3>
        <label>Full Name</label><br>
        <input type="text" name="name" placeholder="Your Name" required><br><br>

        <label>Shipping Address</label><br>
        <input type="text" name="address" placeholder="Address" required><br><br>

        <label>Payment Method</label><br>
        <select name="payment" required>
          <option value="Credit Card">Credit Card</option>
          <option value="Bank Transfer">Bank Transfer</option>
          <option value="Cash on Delivery">Cash on Delivery</option>
        </select>
      </div>

      <div class="summary">
        <h3>Summary (1 item)</h3>
        <p>Subtotal: $20.00</p>
        <p>Shipping: -</p>
        <p>Est. Taxes: -</p>
        <hr>
        <p><strong>Total: $20.00</strong></p>
        <button type="submit">Checkout</button>
      </div>
    </div>
  </form>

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
