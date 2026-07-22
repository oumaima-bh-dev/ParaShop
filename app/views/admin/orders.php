<div class="page-title">
  <div>
    <h1>Commandes</h1>
    <p>Suivez les commandes clients et mettez à jour leur statut.</p>
  </div>
</div>

<div class="panel">
  <form class="row g-2 mb-3">
    <div class="col-md-5">
      <input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Commande, client, email ou téléphone">
    </div>
    <div class="col-md-5">
      <select class="form-select" name="status">
        <option value="">Tous les statuts</option>
        <?php foreach ($statuses as $key => $label): ?>
          <option value="<?= e($key) ?>" <?= $status === $key ? 'selected' : '' ?>><?= e($label) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <button class="btn btn-primary w-100">Filtrer</button>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th>Commande</th>
          <th>Client</th>
          <th>Total</th>
          <th>Paiement</th>
          <th>Statut</th>
          <th>Date</th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$orders): ?>
          <tr><td colspan="7" class="text-center py-4">Aucune commande trouvée.</td></tr>
        <?php endif; ?>
        <?php foreach ($orders as $order): ?>
          <tr>
            <td><strong><?= e($order['order_number']) ?></strong></td>
            <td>
              <?= e($order['customer_name']) ?>
              <div class="small text-muted"><?= e($order['customer_email']) ?> · <?= e($order['customer_phone']) ?></div>
            </td>
            <td><?= e(money($order['total'])) ?></td>
            <td><?= e(payment_methods()[$order['payment_method'] ?? ''] ?? ($order['payment_method'] ?? 'Non renseigné')) ?></td>
            <td><?= status_badge($order['status']) ?></td>
            <td><?= e(date('d/m/Y H:i', strtotime($order['created_at']))) ?></td>
            <td class="text-end text-nowrap">
              <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#orderDetail<?= (int)$order['id'] ?>">Détails</button>
            </td>
          </tr>

          <div class="modal fade" id="orderDetail<?= (int)$order['id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
              <div class="modal-content">
                <div class="modal-header">
                  <h2 class="modal-title h5">Commande <?= e($order['order_number']) ?></h2>
                  <button class="btn-close" type="button" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <div class="row g-3 mb-3">
                    <div class="col-md-6">
                      <div class="mini-card">
                        <strong>Client</strong>
                        <p class="mb-0"><?= e($order['customer_name']) ?><br><?= e($order['customer_email']) ?><br><?= e($order['customer_phone']) ?></p>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="mini-card">
                        <strong>Livraison</strong>
                        <p class="mb-0"><?= nl2br(e($order['shipping_address'])) ?></p>
                      </div>
                    </div>
                  </div>

                  <div class="table-responsive">
                    <table class="table table-sm">
                      <thead><tr><th>Produit</th><th>Qté</th><th>PU</th><th>Total</th></tr></thead>
                      <tbody>
                        <?php foreach (($itemsByOrder[(int)$order['id']] ?? []) as $item): ?>
                          <tr>
                            <td><?= e($item['product_name']) ?></td>
                            <td><?= (int)$item['quantity'] ?></td>
                            <td><?= e(money($item['unit_price'])) ?></td>
                            <td><?= e(money($item['line_total'])) ?></td>
                          </tr>
                        <?php endforeach; ?>
                      </tbody>
                      <tfoot>
                        <tr><th colspan="3">Sous-total</th><th><?= e(money($order['subtotal'])) ?></th></tr>
                        <tr><th colspan="3">Livraison</th><th><?= e(money($order['shipping_fee'])) ?></th></tr>
                        <tr><th colspan="3">Total</th><th><?= e(money($order['total'])) ?></th></tr>
                      </tfoot>
                    </table>
                  </div>
                </div>
                <div class="modal-footer">
                  <form class="d-flex gap-2 flex-wrap" method="post" action="<?= e(url('/admin/orders/status')) ?>">
                    <?= csrf_input() ?>
                    <input type="hidden" name="id" value="<?= (int)$order['id'] ?>">
                    <select class="form-select" name="status">
                      <?php foreach ($statuses as $key => $label): ?>
                        <option value="<?= e($key) ?>" <?= $order['status'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <button class="btn btn-primary">Mettre à jour</button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
