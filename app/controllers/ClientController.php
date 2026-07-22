<?php

declare(strict_types=1);

function product_card(array $product): string
{
    $image = $product['image'] ? url('/' . $product['image']) : url('/assets/img-placeholder.svg');
    $available = (int)$product['stock_quantity'] > 0;

    return '<div class="col-12 col-sm-6 col-xl-4">
  <div class="product-card h-100 reveal-card">
    <a class="product-image-link" href="' . e(url('/product') . '?id=' . (int)$product['id']) . '"><img src="' . e($image) . '" alt="' . e($product['name']) . '"></a>
    <button class="favorite-dot" type="button" aria-label="Favori">♡</button>
    <div class="p-4">
      <div class="product-meta">' . e($product['brand_name'] ?? '') . '</div>
      <h2 class="h5 mt-1 mb-2">' . e($product['name']) . '</h2>
      <p class="small product-desc">' . e($product['short_description']) . '</p>
      <div class="d-flex justify-content-between align-items-center gap-2 mt-3">
        <strong class="product-price">' . e(money($product['price'])) . '</strong>
        ' . ($available ? '<button class="btn btn-add" data-add-cart data-id="' . (int)$product['id'] . '" data-name="' . e($product['name']) . '" data-price="' . e($product['price']) . '">Ajouter</button>' : '<span class="badge badge-soft-pink">Rupture</span>') . '
      </div>
    </div>
  </div>
</div>';
}

function client_home(): void
{
    $featured = all_rows(
        'SELECT p.*, c.name AS category_name, b.name AS brand_name
         FROM products p
         LEFT JOIN categories c ON c.id = p.category_id
         LEFT JOIN brands b ON b.id = p.brand_id
         WHERE p.status = "active"
         ORDER BY p.created_at DESC
         LIMIT 6'
    );

    $content = '<section class="hero premium-hero">
  <div class="row align-items-center g-4">
    <div class="col-lg-5">
      <span class="eyebrow">+ Santé, beauté et bien-être</span>
      <h1>Votre parapharmacie en ligne pour votre <span>bien-être au quotidien</span></h1>
      <p>Découvrez notre sélection de produits de soins, santé et bien-être au meilleur prix. Qualité, fiabilité et conseils au rendez-vous.</p>
      <form class="hero-search" action="' . e(url('/products')) . '">
        <input class="form-control form-control-lg" name="q" placeholder="Rechercher un produit, une marque...">
        <button class="btn btn-primary btn-lg">Rechercher</button>
      </form>
      <div class="hero-benefits">
        <div><span>✓</span><strong>Produits de qualité</strong><small>Sélectionnés avec soin</small></div>
        <div><span>✦</span><strong>Livraison rapide</strong><small>Partout au Maroc</small></div>
        <div><span>○</span><strong>Paiement sécurisé</strong><small>100% confiance</small></div>
      </div>
    </div>
    <div class="col-lg-7">
      <div class="hero-visual" aria-hidden="true">
        <div class="product-stage">
          <div class="bottle bottle-tall"></div>
          <div class="bottle bottle-soft"></div>
          <div class="jar"></div>
          <div class="dropper"></div>
          <div class="leaf leaf-a"></div>
          <div class="leaf leaf-b"></div>
        </div>
        <div class="floating-card">
          <span>☆</span>
          <strong> Conseils Santé </strong>
          <small>Nos produits répondent aux besoins de toute la famille avec des conseils fiables.</small>
          <a class="btn btn-pink" href="' . e(url('/products')) . '">En savoir plus</a>
        </div>
      </div>
    </div>
  </div>
</section>
<div class="section-heading">
  <h2>Nouveautés <span>♡</span></h2>
  <a href="' . e(url('/products')) . '">Voir tout le catalogue →</a>
</div>
<div class="row g-4">';

    foreach ($featured as $product) {
        $content .= product_card($product);
    }

    $content .= '</div>
<section class="trust-band">
  <div><span>▣</span><strong>+1000 Produits</strong><small>Soins, santé et bien-être</small></div>
  <div><span>◇</span><strong>Meilleures marques</strong><small>Sélectionnées pour vous</small></div>
  <div><span>◎</span><strong>Conseils d’experts</strong><small>À votre écoute</small></div>
  <div><span>♡</span><strong>Satisfaction garantie</strong><small>Retour facile</small></div>
</section>';

    render_layout('Accueil', $content);
}

function client_products(): void
{
    $q = trim((string)($_GET['q'] ?? ''));
    $categoryId = (int)($_GET['category_id'] ?? 0);
    $brandId = (int)($_GET['brand_id'] ?? 0);
    $where = ['p.status = "active"'];
    $params = [];

    if ($q !== '') {
        $where[] = '(p.name LIKE ? OR p.short_description LIKE ? OR p.description LIKE ? OR b.name LIKE ?)';
        array_push($params, like($q), like($q), like($q), like($q));
    }
    if ($categoryId > 0) {
        $where[] = 'p.category_id = ?';
        $params[] = $categoryId;
    }
    if ($brandId > 0) {
        $where[] = 'p.brand_id = ?';
        $params[] = $brandId;
    }

    $whereSql = implode(' AND ', $where);
    $count = one("SELECT COUNT(*) AS total FROM products p LEFT JOIN brands b ON b.id = p.brand_id WHERE {$whereSql}", $params);
    $p = paginate((int)($count['total'] ?? 0), max(1, (int)($_GET['page'] ?? 1)), 9);
    $products = all_rows(
        "SELECT p.*, c.name AS category_name, b.name AS brand_name
         FROM products p
         LEFT JOIN categories c ON c.id = p.category_id
         LEFT JOIN brands b ON b.id = p.brand_id
         WHERE {$whereSql}
         ORDER BY p.name
         LIMIT {$p['per']} OFFSET {$p['offset']}",
        $params
    );
    $categories = all_rows('SELECT * FROM categories ORDER BY name');
    $brands = all_rows('SELECT * FROM brands ORDER BY name');

    $content = '<div class="page-title"><div><h1>Catalogue</h1><p>Recherchez par catégorie, marque ou mot-clé.</p></div></div>
<div class="row g-4"><aside class="col-lg-3"><div class="filter-panel sticky-lg-top filter-sticky"><h2 class="h5">Filtres</h2><form><div class="mb-3"><label class="form-label">Mot-clé</label><input class="form-control" name="q" value="' . e($q) . '"></div><div class="mb-3"><label class="form-label">Catégorie</label><select class="form-select" name="category_id"><option value="">Toutes</option>';

    foreach ($categories as $category) {
        $content .= '<option value="' . (int)$category['id'] . '"' . ($categoryId === (int)$category['id'] ? ' selected' : '') . '>' . e($category['name']) . '</option>';
    }

    $content .= '</select></div><div class="mb-3"><label class="form-label">Marque</label><select class="form-select" name="brand_id"><option value="">Toutes</option>';

    foreach ($brands as $brand) {
        $content .= '<option value="' . (int)$brand['id'] . '"' . ($brandId === (int)$brand['id'] ? ' selected' : '') . '>' . e($brand['name']) . '</option>';
    }

    $content .= '</select></div><button class="btn btn-primary w-100">Filtrer</button></form></div></aside><section class="col-lg-9"><div class="row g-4">';

    if (!$products) {
        $content .= '<div class="col-12"><div class="empty-state"><p>Aucun produit trouvé.</p></div></div>';
    }

    foreach ($products as $product) {
        $content .= product_card($product);
    }

    $content .= '</div><div class="mt-4">' . pagination($p, '/products', ['q' => $q, 'category_id' => $categoryId, 'brand_id' => $brandId]) . '</div></section></div>';

    render_layout('Catalogue', $content);
}

function client_categories(): void
{
    $categories = all_rows(
        'SELECT c.*, COUNT(p.id) AS products_count
         FROM categories c
         LEFT JOIN products p ON p.category_id = c.id AND p.status = "active"
         GROUP BY c.id
         ORDER BY c.name'
    );

    $content = '<div class="page-title"><div><h1>Cat&eacute;gories</h1><p>Explorez les familles de soins et trouvez rapidement les produits adapt&eacute;s.</p></div></div>
<div class="taxonomy-grid">';

    if (!$categories) {
        $content .= '<div class="empty-state"><p>Aucune cat&eacute;gorie disponible pour le moment.</p></div>';
    }

    foreach ($categories as $category) {
        $content .= '<a class="taxonomy-card" href="' . e(url('/products') . '?category_id=' . (int)$category['id']) . '">
  <span class="taxonomy-icon">+</span>
  <strong>' . e($category['name']) . '</strong>
  <small>' . e($category['description'] ?: 'Produits de parapharmacie') . '</small>
  <em>' . (int)$category['products_count'] . ' produit(s)</em>
</a>';
    }

    $content .= '</div>';
    render_layout('Catégories', $content);
}

function client_brands(): void
{
    $brands = all_rows(
        'SELECT b.*, COUNT(p.id) AS products_count
         FROM brands b
         LEFT JOIN products p ON p.brand_id = b.id AND p.status = "active"
         GROUP BY b.id
         ORDER BY b.name'
    );

    $content = '<div class="page-title"><div><h1>Marques</h1><p>D&eacute;couvrez les marques disponibles dans votre parapharmacie en ligne.</p></div></div>
<div class="taxonomy-grid">';

    if (!$brands) {
        $content .= '<div class="empty-state"><p>Aucune marque disponible pour le moment.</p></div>';
    }

    foreach ($brands as $brand) {
        $initial = strtoupper(substr((string)$brand['name'], 0, 1));
        $content .= '<a class="taxonomy-card" href="' . e(url('/products') . '?brand_id=' . (int)$brand['id']) . '">
  <span class="taxonomy-icon">' . e($initial) . '</span>
  <strong>' . e($brand['name']) . '</strong>
  <small>' . e($brand['description'] ?: 'Marque sélectionnée') . '</small>
  <em>' . (int)$brand['products_count'] . ' produit(s)</em>
</a>';
    }

    $content .= '</div>';
    render_layout('Marques', $content);
}

function client_product(): void
{
    $id = (int)($_GET['id'] ?? 0);
    $product = one(
        'SELECT p.*, c.name AS category_name, b.name AS brand_name
         FROM products p
         LEFT JOIN categories c ON c.id = p.category_id
         LEFT JOIN brands b ON b.id = p.brand_id
         WHERE p.id = ? AND p.status = "active"',
        [$id]
    );

    if (!$product) {
        http_response_code(404);
        render_layout('Produit introuvable', '<div class="empty-state"><h1>Produit introuvable</h1><p>Ce produit n’existe pas ou n’est plus disponible.</p></div>');
        return;
    }

    $related = all_rows(
        'SELECT p.*, c.name AS category_name, b.name AS brand_name
         FROM products p
         LEFT JOIN categories c ON c.id = p.category_id
         LEFT JOIN brands b ON b.id = p.brand_id
         WHERE p.status = "active" AND p.id <> ? AND (p.category_id = ? OR p.brand_id = ?)
         ORDER BY p.created_at DESC
         LIMIT 4',
        [(int)$product['id'], (int)$product['category_id'], (int)$product['brand_id']]
    );

    render_view($product['name'], 'client/product', compact('product', 'related'));
}

function client_cart(): void
{
    render_view('Panier', 'client/cart');
}

function client_cart_add(): void
{
    verify_csrf();
    $productId = (int)($_POST['product_id'] ?? 0);
    $quantity = max(1, (int)($_POST['quantity'] ?? 1));
    if ($productId > 0) {
        $_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + $quantity;
        flash('success', 'Produit ajouté au panier.');
    }
    redirect_to('/cart');
}

function client_cart_update(): void
{
    verify_csrf();
    foreach (($_POST['quantities'] ?? []) as $productId => $quantity) {
        $productId = (int)$productId;
        $quantity = (int)$quantity;
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$productId]);
        } else {
            $_SESSION['cart'][$productId] = $quantity;
        }
    }
    flash('success', 'Panier mis à jour.');
    redirect_to('/cart');
}

function client_cart_remove(): void
{
    verify_csrf();
    unset($_SESSION['cart'][(int)($_POST['product_id'] ?? 0)]);
    flash('success', 'Article retiré.');
    redirect_to('/cart');
}

function client_cart_clear(): void
{
    verify_csrf();
    unset($_SESSION['cart']);
    flash('success', 'Panier vidé.');
    redirect_to('/cart');
}

function client_checkout(): void
{
    require_login();
    $user = current_user();
    $profile = one('SELECT phone, address FROM users WHERE id = ?', [(int)$user['id']]) ?? ['phone' => '', 'address' => ''];
    $paymentMethods = payment_methods();

    render_view('Validation commande', 'client/checkout', compact('user', 'profile', 'paymentMethods'));
}

function payment_methods(): array
{
    return [
        'cash_on_delivery' => 'Paiement à la livraison',
        'card' => 'Carte bancaire',
        'bank_transfer' => 'Virement bancaire',
    ];
}

function create_order_from_cart(int $userId, array $cart, array $customer, string $paymentMethod = 'cash_on_delivery'): int
{
    if (!$cart) {
        throw new RuntimeException('Panier vide.');
    }

    if (!array_key_exists($paymentMethod, payment_methods())) {
        $paymentMethod = 'cash_on_delivery';
    }

    $pdo = db();
    $pdo->beginTransaction();

    try {
        $items = [];
        $subtotal = 0.0;
        foreach ($cart as $line) {
            $productId = (int)($line['id'] ?? 0);
            $quantity = max(1, (int)($line['qty'] ?? 1));
            $product = one('SELECT * FROM products WHERE id = ? AND status = "active" FOR UPDATE', [$productId]);

            if (!$product) {
                throw new RuntimeException('Produit indisponible.');
            }
            if ((int)$product['stock_quantity'] < $quantity) {
                throw new RuntimeException('Stock insuffisant pour ' . $product['name'] . '.');
            }

            $lineTotal = (float)$product['price'] * $quantity;
            $items[] = ['product' => $product, 'quantity' => $quantity, 'line_total' => $lineTotal];
            $subtotal += $lineTotal;
        }

        $shipping = $subtotal >= 500 ? 0.0 : 25.0;
        $total = $subtotal + $shipping;
        $orderNumber = 'CMD-' . date('Ymd') . '-' . random_int(1000, 9999);

        run_sql(
            'INSERT INTO orders (user_id, order_number, status, subtotal, shipping_fee, total, payment_method, customer_name, customer_email, customer_phone, shipping_address, created_at, updated_at) VALUES (?, ?, "pending", ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())',
            [$userId, $orderNumber, $subtotal, $shipping, $total, $paymentMethod, $customer['name'], $customer['email'], $customer['phone'], $customer['address']]
        );
        $orderId = (int)$pdo->lastInsertId();

        foreach ($items as $item) {
            $product = $item['product'];
            run_sql(
                'INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, line_total, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())',
                [$orderId, (int)$product['id'], $product['name'], (float)$product['price'], (int)$item['quantity'], (float)$item['line_total']]
            );
            run_sql('UPDATE products SET stock_quantity = stock_quantity - ?, updated_at = NOW() WHERE id = ?', [(int)$item['quantity'], (int)$product['id']]);
        }

        run_sql('UPDATE users SET phone = ?, address = ?, updated_at = NOW() WHERE id = ?', [$customer['phone'], $customer['address'], $userId]);
        $pdo->commit();
        return $orderId;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function client_place_order(): void
{
    require_login();
    verify_csrf();

    $cart = json_decode((string)($_POST['cart_json'] ?? '[]'), true);
    if (!is_array($cart)) {
        $cart = [];
    }

    $customer = [
        'name' => trim((string)($_POST['name'] ?? '')),
        'email' => trim((string)($_POST['email'] ?? '')),
        'phone' => trim((string)($_POST['phone'] ?? '')),
        'address' => trim((string)($_POST['address'] ?? '')),
    ];
    $paymentMethod = (string)($_POST['payment_method'] ?? 'cash_on_delivery');

    if ($customer['name'] === '' || !filter_var($customer['email'], FILTER_VALIDATE_EMAIL) || $customer['phone'] === '' || $customer['address'] === '') {
        flash('danger', 'Informations de livraison invalides.');
        redirect_to('/checkout');
    }

    try {
        create_order_from_cart((int)current_user()['id'], $cart, $customer, $paymentMethod);
        flash('success', 'Commande créée avec succès.');
        redirect_to('/orders?clear_cart=1');
    } catch (Throwable $e) {
        flash('danger', $e->getMessage());
        redirect_to('/checkout');
    }
}

function client_orders(): void
{
    require_login();
    if (is_admin()) {
        redirect_to('/admin/orders');
    }

    $orders = all_rows('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC', [(int)current_user()['id']]);
    render_view('Mes commandes', 'client/orders', compact('orders'));
}

function client_profile(): void
{
    require_login();
    if (is_admin()) {
        redirect_to('/admin');
    }

    $profile = one('SELECT id, name, email, phone, address FROM users WHERE id = ?', [(int)current_user()['id']]);
    render_view('Mon profil', 'client/profile', compact('profile'));
}

function client_profile_update(): void
{
    require_login();
    verify_csrf();

    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $address = trim((string)($_POST['address'] ?? ''));

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || $address === '') {
        flash('danger', 'Veuillez remplir correctement tous les champs.');
        redirect_to('/profile');
    }

    $existing = one('SELECT id FROM users WHERE email = ? AND id <> ?', [$email, (int)current_user()['id']]);
    if ($existing) {
        flash('danger', 'Cet email est déjà utilisé.');
        redirect_to('/profile');
    }

    run_sql('UPDATE users SET name = ?, email = ?, phone = ?, address = ?, updated_at = NOW() WHERE id = ?', [$name, $email, $phone, $address, (int)current_user()['id']]);
    $_SESSION['user']['name'] = $name;
    $_SESSION['user']['email'] = $email;

    flash('success', 'Profil mis à jour.');
    redirect_to('/profile');
}
