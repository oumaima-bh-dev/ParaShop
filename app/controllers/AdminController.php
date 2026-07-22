<?php

declare(strict_types=1);

function order_statuses(): array
{
    return [
        'pending' => 'En attente',
        'confirmed' => 'Confirmée',
        'shipped' => 'Expédiée',
        'delivered' => 'Livrée',
        'cancelled' => 'Annulée',
    ];
}

function admin_dashboard(): void
{
    require_admin();

    $stats = [
        'revenue' => (float)(one('SELECT COALESCE(SUM(total),0) AS total FROM orders WHERE status <> "cancelled"')['total'] ?? 0),
        'orders' => (int)(one('SELECT COUNT(*) AS total FROM orders')['total'] ?? 0),
        'customers' => (int)(one('SELECT COUNT(*) AS total FROM users WHERE role = "customer"')['total'] ?? 0),
        'out_stock' => (int)(one('SELECT COUNT(*) AS total FROM products WHERE stock_quantity <= 0')['total'] ?? 0),
    ];
    $sales = all_rows(
        'SELECT DATE(created_at) AS day, SUM(total) AS total
         FROM orders
         WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 14 DAY) AND status <> "cancelled"
         GROUP BY DATE(created_at)
         ORDER BY day'
    );
    $statuses = all_rows('SELECT status, COUNT(*) AS total FROM orders GROUP BY status ORDER BY status');
    $top = all_rows(
        'SELECT product_name, SUM(quantity) AS qty
         FROM order_items
         GROUP BY product_name
         ORDER BY qty DESC
         LIMIT 5'
    );
    $low = all_rows('SELECT name, stock_quantity FROM products WHERE stock_quantity <= ? ORDER BY stock_quantity ASC LIMIT 8', [LOW_STOCK_THRESHOLD]);

    $content = '<div class="page-title"><div><h1>Dashboard administration</h1><p>Vue globale des ventes, commandes, clients et stocks de la parapharmacie.</p></div></div>
<div class="row g-3 mb-4">'
        . stat_card('Chiffre d’affaires', money($stats['revenue']))
        . stat_card('Commandes', (string)$stats['orders'])
        . stat_card('Clients', (string)$stats['customers'])
        . stat_card('Ruptures', (string)$stats['out_stock'])
        . '</div>
<div class="row g-3 mb-4">
  <div class="col-lg-8"><div class="panel"><h2 class="h5">Évolution des ventes</h2><div class="chart-box"><canvas id="salesChart"></canvas></div></div></div>
  <div class="col-lg-4"><div class="panel"><h2 class="h5">Statuts commandes</h2><div class="chart-box"><canvas id="statusChart"></canvas></div></div></div>
</div>
<div class="row g-3">
  <div class="col-lg-6"><div class="panel"><h2 class="h5">Produits les plus vendus</h2><table class="table table-sm"><tbody>';
    foreach ($top as $item) {
        $content .= '<tr><td>' . e($item['product_name']) . '</td><td class="text-end">' . (int)$item['qty'] . '</td></tr>';
    }
    $content .= '</tbody></table></div></div><div class="col-lg-6"><div class="panel"><h2 class="h5">Stock critique</h2><table class="table table-sm"><tbody>';
    foreach ($low as $item) {
        $content .= '<tr><td>' . e($item['name']) . '</td><td class="text-end">' . (int)$item['stock_quantity'] . '</td></tr>';
    }
    $content .= '</tbody></table></div></div></div>';

    $scripts = '<script>
chartLine("salesChart",' . json_encode(array_column($sales, 'day')) . ',' . json_encode(array_map('floatval', array_column($sales, 'total'))) . ',"Ventes");
chartDoughnut("statusChart",' . json_encode(array_column($statuses, 'status')) . ',' . json_encode(array_map('intval', array_column($statuses, 'total'))) . ');
</script>';
    render_layout('Dashboard', $content, $scripts);
}

function admin_categories(): void
{
    require_admin();
    $items = all_rows('SELECT * FROM categories ORDER BY name');
    render_view('Catégories', 'admin/categories', compact('items'));
}

function admin_brands(): void
{
    require_admin();
    $items = all_rows('SELECT * FROM brands ORDER BY name');
    render_view('Marques', 'admin/brands', compact('items'));
}

function admin_category_save(): void
{
    admin_save_taxonomy('categories', '/admin/categories');
}

function admin_brand_save(): void
{
    admin_save_taxonomy('brands', '/admin/brands');
}

function admin_save_taxonomy(string $table, string $route): void
{
    require_admin();
    verify_csrf();

    if (!in_array($table, ['categories', 'brands'], true)) {
        flash('danger', 'Action non autorisée.');
        redirect_to('/admin');
    }

    $id = (int)($_POST['id'] ?? 0);
    $name = trim((string)($_POST['name'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));

    if ($name === '') {
        flash('danger', 'Nom requis.');
        redirect_to($route);
    }

    try {
        if ($id > 0) {
            run_sql("UPDATE {$table} SET name = ?, description = ?, updated_at = NOW() WHERE id = ?", [$name, $description, $id]);
        } else {
            run_sql("INSERT INTO {$table} (name, description, created_at, updated_at) VALUES (?, ?, NOW(), NOW())", [$name, $description]);
        }
        flash('success', 'Enregistrement effectué.');
    } catch (Throwable $e) {
        flash('danger', 'Impossible d’enregistrer. Le nom existe peut-être déjà.');
    }

    redirect_to($route);
}

function admin_category_delete(): void
{
    admin_delete_taxonomy('categories', '/admin/categories');
}

function admin_brand_delete(): void
{
    admin_delete_taxonomy('brands', '/admin/brands');
}

function admin_delete_taxonomy(string $table, string $route): void
{
    require_admin();
    verify_csrf();

    if (!in_array($table, ['categories', 'brands'], true)) {
        flash('danger', 'Action non autorisée.');
        redirect_to('/admin');
    }

    run_sql("DELETE FROM {$table} WHERE id = ?", [(int)($_POST['id'] ?? 0)]);
    flash('success', 'Suppression effectuée.');
    redirect_to($route);
}

function admin_products(): void
{
    require_admin();

    $q = trim((string)($_GET['q'] ?? ''));
    $params = [];
    $where = '1=1';
    if ($q !== '') {
        $where = '(p.name LIKE ? OR b.name LIKE ? OR c.name LIKE ?)';
        $params = [like($q), like($q), like($q)];
    }

    $count = one("SELECT COUNT(*) AS total FROM products p LEFT JOIN brands b ON b.id = p.brand_id LEFT JOIN categories c ON c.id = p.category_id WHERE {$where}", $params);
    $p = paginate((int)($count['total'] ?? 0), max(1, (int)($_GET['page'] ?? 1)), 10);
    $products = all_rows(
        "SELECT p.*, c.name AS category_name, b.name AS brand_name
         FROM products p
         LEFT JOIN categories c ON c.id = p.category_id
         LEFT JOIN brands b ON b.id = p.brand_id
         WHERE {$where}
         ORDER BY p.created_at DESC
         LIMIT {$p['per']} OFFSET {$p['offset']}",
        $params
    );
    $categories = all_rows('SELECT * FROM categories ORDER BY name');
    $brands = all_rows('SELECT * FROM brands ORDER BY name');

    render_view('Produits', 'admin/products', compact('products', 'categories', 'brands', 'q', 'p'));
}

function admin_product_save(): void
{
    require_admin();
    verify_csrf();

    $id = (int)($_POST['id'] ?? 0);
    $name = trim((string)($_POST['name'] ?? ''));
    $categoryId = (int)($_POST['category_id'] ?? 0);
    $brandId = (int)($_POST['brand_id'] ?? 0);

    if ($name === '' || $categoryId <= 0 || $brandId <= 0) {
        flash('danger', 'Nom, catégorie et marque sont obligatoires.');
        redirect_to('/admin/products');
    }

    if (!one('SELECT id FROM categories WHERE id = ?', [$categoryId]) || !one('SELECT id FROM brands WHERE id = ?', [$brandId])) {
        flash('danger', 'Catégorie ou marque invalide.');
        redirect_to('/admin/products');
    }

    try {
        $old = $id ? one('SELECT image FROM products WHERE id = ?', [$id]) : null;
        $image = upload_product_image($old['image'] ?? null);
        $params = [
            $categoryId,
            $brandId,
            $name,
            trim((string)($_POST['short_description'] ?? '')),
            trim((string)($_POST['description'] ?? '')),
            trim((string)($_POST['usage_advice'] ?? '')),
            max(0, (float)($_POST['price'] ?? 0)),
            max(0, (int)($_POST['stock_quantity'] ?? 0)),
            $image,
            in_array($_POST['status'] ?? 'active', ['active', 'inactive'], true) ? $_POST['status'] : 'active',
        ];

        if ($id > 0) {
            run_sql('UPDATE products SET category_id = ?, brand_id = ?, name = ?, short_description = ?, description = ?, usage_advice = ?, price = ?, stock_quantity = ?, image = ?, status = ?, updated_at = NOW() WHERE id = ?', [...$params, $id]);
        } else {
            run_sql('INSERT INTO products (category_id, brand_id, name, short_description, description, usage_advice, price, stock_quantity, image, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())', $params);
        }

        flash('success', 'Produit enregistré.');
    } catch (Throwable $e) {
        flash('danger', $e->getMessage());
    }

    redirect_to('/admin/products');
}

function admin_product_delete(): void
{
    require_admin();
    verify_csrf();

    $id = (int)($_POST['id'] ?? 0);
    $product = one('SELECT image FROM products WHERE id = ?', [$id]);
    run_sql('DELETE FROM products WHERE id = ?', [$id]);

    if ($product && $product['image']) {
        $path = dirname(__DIR__, 2) . '/' . $product['image'];
        if (is_file($path)) {
            unlink($path);
        }
    }

    flash('success', 'Produit supprimé.');
    redirect_to('/admin/products');
}

function admin_customers(): void
{
    require_admin();
    $customers = all_rows(
        'SELECT users.*, COUNT(orders.id) AS orders_count, COALESCE(SUM(orders.total),0) AS total_spent
         FROM users
         LEFT JOIN orders ON orders.user_id = users.id
         WHERE users.role = "customer"
         GROUP BY users.id
         ORDER BY users.created_at DESC'
    );

    render_view('Clients', 'admin/customers', compact('customers'));
}

function admin_orders(): void
{
    require_admin();

    $status = trim((string)($_GET['status'] ?? ''));
    $q = trim((string)($_GET['q'] ?? ''));
    $params = [];
    $where = ['1=1'];

    if (array_key_exists($status, order_statuses())) {
        $where[] = 'status = ?';
        $params[] = $status;
    }
    if ($q !== '') {
        $where[] = '(order_number LIKE ? OR customer_name LIKE ? OR customer_email LIKE ? OR customer_phone LIKE ?)';
        array_push($params, like($q), like($q), like($q), like($q));
    }

    $whereSql = implode(' AND ', $where);
    $orders = all_rows("SELECT * FROM orders WHERE {$whereSql} ORDER BY created_at DESC", $params);
    $itemsByOrder = [];

    if ($orders) {
        $ids = array_map(static fn(array $order): int => (int)$order['id'], $orders);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $items = all_rows("SELECT * FROM order_items WHERE order_id IN ({$placeholders}) ORDER BY id", $ids);
        foreach ($items as $item) {
            $itemsByOrder[(int)$item['order_id']][] = $item;
        }
    }

    $statuses = order_statuses();
    render_view('Commandes', 'admin/orders', compact('orders', 'itemsByOrder', 'statuses', 'status', 'q'));
}

function admin_order_show(): void
{
    require_admin();

    $order = one('SELECT * FROM orders WHERE id = ?', [(int)($_GET['id'] ?? 0)]);
    if (!$order) {
        render_layout('Commande introuvable', '<div class="empty-state">Commande introuvable.</div>');
        return;
    }

    $items = all_rows('SELECT * FROM order_items WHERE order_id = ?', [(int)$order['id']]);
    $statuses = order_statuses();
    $itemsByOrder = [(int)$order['id'] => $items];
    $orders = [$order];
    $status = '';
    $q = '';

    render_view('Détail commande', 'admin/orders', compact('orders', 'itemsByOrder', 'statuses', 'status', 'q'));
}

function admin_order_status(): void
{
    require_admin();
    verify_csrf();

    $id = (int)($_POST['id'] ?? 0);
    $status = (string)($_POST['status'] ?? 'pending');
    if (!array_key_exists($status, order_statuses())) {
        $status = 'pending';
    }

    run_sql('UPDATE orders SET status = ?, updated_at = NOW() WHERE id = ?', [$status, $id]);
    flash('success', 'Statut mis à jour.');
    redirect_to('/admin/orders');
}
