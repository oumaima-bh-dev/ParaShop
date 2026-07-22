<div class="page-title">
  <div>
    <h1>Marques</h1>
    <p>Ajoutez, modifiez ou supprimez les marques des produits.</p>
  </div>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#brandAddModal">Ajouter une marque</button>
</div>

<div class="panel table-responsive">
  <table class="table table-hover align-middle">
    <thead>
      <tr>
        <th>Nom</th>
        <th>Description</th>
        <th class="text-end">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$items): ?>
        <tr><td colspan="3" class="text-center py-4">Aucune marque enregistrée.</td></tr>
      <?php endif; ?>
      <?php foreach ($items as $item): ?>
        <tr>
          <td><strong><?= e($item['name']) ?></strong></td>
          <td><?= e($item['description']) ?></td>
          <td class="text-end">
            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#brandEdit<?= (int)$item['id'] ?>">Modifier</button>
            <form class="d-inline" method="post" action="<?= e(url('/admin/brands/delete')) ?>" onsubmit="return confirm('Supprimer cette marque ?')">
              <?= csrf_input() ?>
              <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
              <button class="btn btn-sm btn-outline-danger">Supprimer</button>
            </form>
          </td>
        </tr>

        <div class="modal fade" id="brandEdit<?= (int)$item['id'] ?>" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog">
            <form class="modal-content" method="post" action="<?= e(url('/admin/brands/save')) ?>">
              <?= csrf_input() ?>
              <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
              <div class="modal-header"><h2 class="modal-title h5">Modifier la marque</h2><button class="btn-close" type="button" data-bs-dismiss="modal"></button></div>
              <div class="modal-body">
                <div class="mb-3"><label class="form-label">Nom</label><input class="form-control" name="name" value="<?= e($item['name']) ?>" required></div>
                <div class="mb-3"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3"><?= e($item['description']) ?></textarea></div>
              </div>
              <div class="modal-footer"><button class="btn btn-primary">Enregistrer</button></div>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="modal fade" id="brandAddModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="<?= e(url('/admin/brands/save')) ?>">
      <?= csrf_input() ?>
      <div class="modal-header"><h2 class="modal-title h5">Ajouter une marque</h2><button class="btn-close" type="button" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div class="mb-3"><label class="form-label">Nom</label><input class="form-control" name="name" required></div>
        <div class="mb-3"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3"></textarea></div>
      </div>
      <div class="modal-footer"><button class="btn btn-primary">Ajouter</button></div>
    </form>
  </div>
</div>
