<footer class="footer">
  <div class="wrap fgrid">
    <div>
      <a class="logo" href="index.php">🎅 Christmas<span>Shopping</span></a>
      <p>Your destination for Christmas decor, lighting and gifts, shipped across the United States.</p>
    </div>
    <div><h4>Company</h4>
      <a href="index.php#about">About Us</a><a href="index.php#products">Shop &amp; Pricing</a><a href="index.php#faq">FAQ</a><a href="index.php#contact">Contact</a></div>
    <div><h4>Legal</h4>
      <a href="privacy.php">Privacy Policy</a><a href="refund.php">Refund Policy</a><a href="terms.php">Terms &amp; Conditions</a></div>
    <div><h4>Business Details</h4>
      <p><?= htmlspecialchars($site['name']) ?><br><?= htmlspecialchars($site['address'][0]) ?><br><?= htmlspecialchars($site['address'][1].', '.$site['address'][2].' '.$site['address'][3]) ?><br><?= htmlspecialchars($site['address'][4]) ?><br>
      <a href="mailto:<?= $site['email'] ?>"><?= $site['email'] ?></a></p></div>
  </div>
  <div class="copy">© <?= date('Y') ?> <?= htmlspecialchars($site['domain']) ?>. All rights reserved. All prices are in US dollars (USD).</div>
</footer>

<div class="overlay" id="overlay"></div>
<aside class="drawer" id="drawer">
  <div class="d-head"><h3>Your Cart</h3><button id="closeCart">✕</button></div>
  <div id="cartItems" class="d-items"></div>
  <div class="d-foot">
    <div class="tot"><span>Subtotal</span><b id="cartTotal">$0.00</b></div>
    <small>Shipping and taxes are shown before you confirm your order.</small>
    <button class="btn full" id="checkoutBtn">Checkout</button>
  </div>
</aside>

<div class="modal" id="checkoutModal">
  <form class="modal-box" method="post" action="send.php">
    <button type="button" class="x" id="closeModal">✕</button>
    <h3>Place Your Order</h3>
    <p class="muted">We will email an order confirmation and the final total (items + shipping + tax) before any payment is taken.</p>
    <input type="hidden" name="type" value="order">
    <input type="hidden" name="cart" id="cartField">
    <input name="name" placeholder="Full name" required>
    <input type="email" name="email" placeholder="Email address" required>
    <input name="address" placeholder="Street address" required>
    <div class="row2"><input name="city" placeholder="City" required><input name="state" placeholder="State" required></div>
    <input name="zip" placeholder="ZIP code" pattern="[0-9]{5}" required>
    <label class="chk"><input type="checkbox" required> I agree to the <a href="terms.php" target="_blank">Terms</a>, <a href="refund.php" target="_blank">Refund Policy</a> and <a href="privacy.php" target="_blank">Privacy Policy</a>.</label>
    <button class="btn full">Submit Order</button>
  </form>
</div>

<div class="toast" id="toast"></div>
<script>const PRODUCTS = <?= json_encode($products) ?>;</script>
<script src="js/main.js"></script>
</body>
</html>
