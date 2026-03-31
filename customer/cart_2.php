<?php

// Dengan cara ni, kalau session dah aktif, dia tak panggil lagi → notice hilang.
// Kalau session belum aktif, dia akan start.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/databasecafeteria.php';

// Cart data dari session
$cart = $_SESSION['cart'] ?? [];
$items = [];
$total = 0;

foreach ($cart as $item_id => $qty) {
    $stmt = $pdo->prepare("SELECT item_id, name, price FROM menu_items WHERE item_id = ?");
    $stmt->execute([$item_id]);
    $item = $stmt->fetch();

    if ($item) {
        $item['quantity'] = $qty;
        $item['subtotal'] = $item['price'] * $qty;
        $items[] = $item;
        $total += $item['subtotal'];
    }
}
?>


<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="mb-0">Your Cart</h5>
  <button class="btn btn-sm btn-outline-danger" onclick="toggleCart()">✕</button>
</div>

<?php if (!empty($items)): ?>
  <?php foreach ($items as $item): ?>
    <div class="cart-item">
      <div class="d-flex justify-content-between">
        <strong><?= htmlspecialchars($item['name']) ?></strong>
        <span>RM <?= number_format($item['price'],2) ?></span>
      </div>

      <div class="d-flex justify-content-between align-items-center mt-2">
        <div class="input-group input-group-sm" style="width: 120px;">
          <button type="button" class="btn btn-outline-secondary"
                  onclick="updateCartQty(<?= (int)$item['item_id'] ?>, 'minus')">−</button>

          <input type="text" class="form-control text-center"
                 value="<?= (int)$item['quantity'] ?>" readonly>

          <button type="button" class="btn btn-outline-secondary"
                  onclick="updateCartQty(<?= (int)$item['item_id'] ?>, 'plus')">+</button>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <hr>
  <div class="d-flex justify-content-between align-items-center">
    <h6 class="mb-0">Total</h6>
    <h6 class="mb-0 fw-bold">RM <?= number_format($total,2) ?></h6>
  </div>

  <a href="checkout.php" class="btn btn-success w-100 mt-3">Checkout</a>
<?php else: ?>
  <p>Your cart is empty.</p>
<?php endif; ?>
