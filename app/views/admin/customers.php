<div class="page-title">
  <div>
    <h1>Clients</h1>
    <p>Liste des utilisateurs inscrits avec leurs coordonnées et achats.</p>
  </div>
</div>

<div class="panel table-responsive">
  <table class="table table-hover align-middle">
    <thead>
      <tr>
        <th>Client</th>
        <th>Email</th>
        <th>Téléphone</th>
        <th>Adresse</th>
        <th>Commandes</th>
        <th>Total dépensé</th>
        <th>Statut</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$customers): ?>
        <tr><td colspan="7" class="text-center py-4">Aucun client inscrit.</td></tr>
      <?php endif; ?>
      <?php foreach ($customers as $customer): ?>
        <tr>
          <td><strong><?= e($customer['name']) ?></strong></td>
          <td><?= e($customer['email']) ?></td>
          <td><?= e($customer['phone']) ?></td>
          <td><?= e($customer['address']) ?></td>
          <td><?= (int)$customer['orders_count'] ?></td>
          <td><?= e(money($customer['total_spent'])) ?></td>
          <td><?= status_badge($customer['status']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
