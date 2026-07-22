<div class="page-title">
  <div>
    <h1>Mes commandes</h1>
    <p>Suivez l&rsquo;historique et le statut de vos achats.</p>
  </div>
</div>

<div class="panel table-responsive">
  <table class="table table-hover align-middle">
    <thead>
      <tr>
        <th>Commande</th>
        <th>Date</th>
        <th>Total</th>
        <th>Statut</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$orders): ?>
        <tr><td colspan="4" class="text-center py-4">Aucune commande pour le moment.</td></tr>
      <?php endif; ?>
      <?php foreach ($orders as $order): ?>
        <tr>
          <td><strong><?= e($order['order_number']) ?></strong></td>
          <td><?= e(date('d/m/Y H:i', strtotime($order['created_at']))) ?></td>
          <td><?= e(money($order['total'])) ?></td>
          <td><?= status_badge($order['status']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
