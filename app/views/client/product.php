<?php
$image = $product['image'] ? url('/' . $product['image']) : url('/assets/img-placeholder.svg');
$inStock = (int)$product['stock_quantity'] > 0;
?>

<div class="row g-4 align-items-start product-detail-page">
  <div class="col-lg-6">
    <div class="product-detail-media">
      <img class="detail-img" src="<?= e($image) ?>" alt="<?= e($product['name']) ?>">
    </div>
  </div>

  <div class="col-lg-6">
    <div class="d-flex flex-wrap gap-2 mb-3">
      <span class="badge badge-soft-green"><?= e($product['category_name']) ?></span>
      <span class="badge badge-soft-yellow"><?= e($product['brand_name']) ?></span>
      <?= $inStock ? '<span class="badge badge-soft-green">En stock</span>' : '<span class="badge badge-soft-pink">Rupture</span>' ?>
    </div>

    <h1 class="display-6 fw-bold"><?= e($product['name']) ?></h1>
    <p class="lead"><?= e($product['short_description']) ?></p>
    <div class="price-xl mb-3"><?= e(money($product['price'])) ?></div>

    <div class="panel mb-4">
      <div class="row g-3 align-items-end">
        <div class="col-sm-4">
          <label class="form-label">Quantit&eacute;</label>
          <input id="productQty" class="form-control form-control-lg" type="number" min="1" max="<?= max(1, (int)$product['stock_quantity']) ?>" value="1" <?= $inStock ? '' : 'disabled' ?>>
        </div>
        <div class="col-sm-8">
          <?php if ($inStock): ?>
            <button class="btn btn-primary btn-add btn-lg w-100" data-add-cart data-qty-input="#productQty" data-id="<?= (int)$product['id'] ?>" data-name="<?= e($product['name']) ?>" data-price="<?= e($product['price']) ?>">
              Ajouter au panier
            </button>
          <?php else: ?>
            <button class="btn btn-secondary btn-lg w-100" disabled>Produit indisponible</button>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="panel mb-3">
      <h2 class="h5">Description</h2>
      <p class="mb-0"><?= nl2br(e($product['description'])) ?></p>
    </div>

    <div class="panel">
      <h2 class="h5">Conseils d&rsquo;utilisation</h2>
      <p class="mb-0"><?= nl2br(e($product['usage_advice'])) ?></p>
    </div>
  </div>
</div>

<section class="mt-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0">Produits li&eacute;s</h2>
    <a href="<?= e(url('/products')) ?>">Voir tout</a>
  </div>
  <div class="row g-3">
    <?php if (!$related): ?>
      <div class="col-12"><div class="empty-state">Aucun produit li&eacute; pour le moment.</div></div>
    <?php endif; ?>
    <?php foreach ($related as $item): ?>
      <?= product_card($item) ?>
    <?php endforeach; ?>
  </div>
</section>
