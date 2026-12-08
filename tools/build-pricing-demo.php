<?php

declare(strict_types=1);

require dirname(__DIR__) . '/ecom_pricing.php';

$stores = ['SIP_innovation' => 'SIP Innovation', 'innov-ecom' => 'Innov Ecom'];
$repo = basename(dirname(__DIR__));
$store = $stores[$argv[1] ?? $repo] ?? 'Storefront';
$sensor = ['base_price' => 100, 'price' => 118, 'tax_percentage' => 18, 'delivery_charge' => 12];
$controller = ['price' => 349, 'tax_percentage' => 5, 'delivery_charge' => 22];
$limit = 6;
$matrix = [];

for ($first = 0; $first <= $limit; $first++) {
    for ($second = 0; $second <= $limit; $second++) {
        $totals = ecom_cart_totals([$sensor + ['qty' => $first], $controller + ['qty' => $second]]);
        $matrix[$first][$second] = $totals;
    }
}

?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($store, ENT_QUOTES, 'UTF-8') ?> Cart Pricing Demo</title>
  <style>
    :root { font-family: system-ui, sans-serif; color: #16241c; background: #ecf3ed; }
    body { margin: 0; }
    main { max-width: 42rem; margin: 4rem auto; padding: 0 1rem; }
    .cart { background: #fff; padding: 1.5rem; border-radius: 1rem; }
    .row { display: flex; gap: 1rem; justify-content: space-between; align-items: center; margin-bottom: .75rem; }
    input { max-width: 5rem; padding: .45rem; font: inherit; }
    dl { margin: 1rem 0 0; border-top: 1px solid #c8d4ca; padding-top: .75rem; }
    dd { margin: 0; font-variant-numeric: tabular-nums; text-align: right; }
  </style>
</head>
<body>
  <main>
    <h1><?= htmlspecialchars($store, ENT_QUOTES, 'UTF-8') ?> Cart Pricing Demo</h1>
    <p>Adjust quantities for two fictional items. The totals come from the storefront’s PHP cart pricing code and use sample delivery charges.</p>
    <section class="cart" aria-label="Sample cart">
      <form id="cart">
        <label class="row">Sensor module quantity <input type="number" min="0" max="<?= $limit ?>" step="1" value="1" required></label>
        <label class="row">Controller board quantity <input type="number" min="0" max="<?= $limit ?>" step="1" value="0" required></label>
      </form>
      <p id="message" role="status"></p>
      <dl id="totals" aria-label="Cart prices" aria-live="polite">
        <div class="row"><dt>Subtotal before tax</dt><dd id="subtotal"></dd></div>
        <div class="row"><dt>Tax portion</dt><dd id="tax"></dd></div>
        <div class="row"><dt>Items total</dt><dd id="items_total"></dd></div>
        <div class="row"><dt>Sample delivery</dt><dd id="delivery_total"></dd></div>
      </dl>
    </section>
  </main>
  <script>
    const matrix = <?= json_encode($matrix, JSON_THROW_ON_ERROR | JSON_HEX_TAG) ?>;
    const cart = document.getElementById('cart');
    const totals = document.getElementById('totals');
    const message = document.getElementById('message');
    const currency = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR' });

    function update() {
      const [first, second] = Array.from(cart.elements, (input) => input.valueAsNumber);
      const current = matrix[first]?.[second];
      message.textContent = current ? '' : 'Enter whole quantities between 0 and <?= $limit ?>.';
      totals.hidden = !current;
      if (current) {
        for (const [key, amount] of Object.entries(current)) {
          document.getElementById(key).textContent = currency.format(amount);
        }
      }
    }

    cart.addEventListener('input', update);
    cart.addEventListener('submit', (event) => event.preventDefault());
    update();
  </script>
</body>
</html>
