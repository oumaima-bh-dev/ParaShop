<?php
$productForm = function (?array $product, string $modalId) use ($categories, $brands): void {
    $isEdit = (bool)$product;
    $image = $product && $product['image'] ? url('/' . $product['image']) : null;
?>
<div class="modal fade" id="<?= e($modalId) ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <form class="modal-content" method="post" enctype="multipart/form-data" action="<?= e(url('/admin/products/save')) ?>">
      <?= csrf_input() ?>
      <input type="hidden" name="id" value="<?= (int)($product['id'] ?? 0) ?>">

      <div class="modal-header">
        <h2 class="modal-title h5"><?= $isEdit ? 'Modifier le produit' : 'Ajouter un produit' ?></h2>
        <button class="btn-close" type="button" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-8">
            <label class="form-label">Nom</label>
            <input class="form-control" name="name" value="<?= e($product['name'] ?? '') ?>" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Statut</label>
            <select class="form-select" name="status">
              <option value="active" <?= ($product['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Actif</option>
              <option value="inactive" <?= ($product['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactif</option>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label">Catégorie</label>
            <select class="form-select" name="category_id" required>
              <?php foreach ($categories as $category): ?>
                <option value="<?= (int)$category['id'] ?>" <?= (int)($product['category_id'] ?? 0) === (int)$category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">Marque</label>
            <select class="form-select" name="brand_id" required>
              <?php foreach ($brands as $brand): ?>
                <option value="<?= (int)$brand['id'] ?>" <?= (int)($product['brand_id'] ?? 0) === (int)$brand['id'] ? 'selected' : '' ?>><?= e($brand['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-12">
            <label class="form-label">Résumé</label>
            <input class="form-control" name="short_description" value="<?= e($product['short_description'] ?? '') ?>">
          </div>
          <div class="col-12">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description" rows="4"><?= e($product['description'] ?? '') ?></textarea>
          </div>
          <div class="col-12">
            <label class="form-label">Conseils d’utilisation</label>
            <textarea class="form-control" name="usage_advice" rows="3"><?= e($product['usage_advice'] ?? '') ?></textarea>
          </div>

          <div class="col-md-4">
            <label class="form-label">Prix</label>
            <input class="form-control" type="number" step="0.01" min="0" name="price" value="<?= e($product['price'] ?? '0') ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label">Stock</label>
            <input class="form-control" type="number" min="0" name="stock_quantity" value="<?= e($product['stock_quantity'] ?? '0') ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label">Image</label>
            <input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
          </div>

          <?php if ($image): ?>
            <div class="col-12">
              <img class="thumb" src="<?= e($image) ?>" alt="">
              <span class="small text-muted ms-2">Image actuelle</span>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-primary">Enregistrer</button>
      </div>
    </form>
  </div>
</div>
<?php }; ?>

<div class="page-title">
  <div>
    <h1>Produits</h1>
    <p>Gérez le catalogue, les images, les prix, les stocks, les catégories et les marques.</p>
  </div>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productAddModal">Ajouter un produit</button>
</div>

<div class="panel">
  <form class="row g-2 mb-3">
    <div class="col-md-10">
      <input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Rechercher par produit, catégorie ou marque">
    </div>
    <div class="col-md-2">
      <button class="btn btn-primary w-100">Rechercher</button>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>Produit</th>
          <th>Catégorie</th>
          <th>Marque</th>
          <th>Prix</th>
          <th>Stock</th>
          <th>Statut</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$products): ?>
          <tr><td colspan="7" class="text-center py-4">Aucun produit trouvé.</td></tr>
        <?php endif; ?>
        <?php foreach ($products as $product): ?>
          <tr>
            <td>
              <?php if ($product['image']): ?>
                <img class="thumb me-2" src="<?= e(url('/' . $product['image'])) ?>" alt="">
              <?php endif; ?>
              <strong><?= e($product['name']) ?></strong>
              <div class="small text-muted"><?= e($product['short_description']) ?></div>
            </td>
            <td><?= e($product['category_name']) ?></td>
            <td><?= e($product['brand_name']) ?></td>
            <td><?= e(money($product['price'])) ?></td>
            <td>
              <span class="<?= (int)$product['stock_quantity'] <= LOW_STOCK_THRESHOLD ? 'text-danger fw-bold' : '' ?>">
                <?= (int)$product['stock_quantity'] ?>
              </span>
            </td>
            <td><?= status_badge($product['status']) ?></td>
            <td class="text-end text-nowrap">
              <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#productEdit<?= (int)$product['id'] ?>">Modifier</button>
              <form class="d-inline" method="post" action="<?= e(url('/admin/products/delete')) ?>" onsubmit="return confirm('Supprimer ce produit ?')">
                <?= csrf_input() ?>
                <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
                <button class="btn btn-sm btn-outline-danger">Supprimer</button>
              </form>
            </td>
          </tr>
          <?php $productForm($product, 'productEdit' . (int)$product['id']); ?>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <?= pagination($p, '/admin/products', ['q' => $q]) ?>
</div>

<?php $productForm(null, 'productAddModal'); ?>
