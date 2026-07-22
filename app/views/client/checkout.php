<div class="page-title">
  <div>
    <h1>Validation de commande</h1>
    <p>V&eacute;rifiez votre panier, choisissez un paiement et confirmez la commande.</p>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="panel mb-3">
      <h2 class="h5">R&eacute;sum&eacute; de commande</h2>
      <div id="checkoutCart"></div>
    </div>

    <div class="panel">
      <h2 class="h5">Mode de paiement</h2>
      <div class="row g-2">
        <?php foreach ($paymentMethods as $key => $label): ?>
          <div class="col-md-4">
            <label class="payment-option">
              <input form="checkoutForm" type="radio" name="payment_method" value="<?= e($key) ?>" <?= $key === 'cash_on_delivery' ? 'checked' : '' ?>>
              <span><?= e($label) ?></span>
            </label>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="panel">
      <h2 class="h5">Adresse de livraison</h2>
      <form method="post" action="<?= e(url('/checkout')) ?>" id="checkoutForm">
        <?= csrf_input() ?>
        <input type="hidden" name="cart_json" id="cartJson">

        <div class="mb-3">
          <label class="form-label">Nom complet</label>
          <input class="form-control" name="name" value="<?= e($user['name']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input class="form-control" type="email" name="email" value="<?= e($user['email']) ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">T&eacute;l&eacute;phone</label>
          <input class="form-control" name="phone" value="<?= e($profile['phone'] ?? '') ?>" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Adresse</label>
          <textarea class="form-control" name="address" rows="4" required><?= e($profile['address'] ?? '') ?></textarea>
        </div>

        <button class="btn btn-primary w-100 btn-lg">Confirmer la commande</button>
      </form>
    </div>
  </div>
</div>
