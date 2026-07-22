<?php

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = request_path();

if (str_starts_with($path, '/api')) {
    api_dispatch($method, $path);
    exit;
}

$routes = [
    'GET /' => 'client_home',
    'GET /products' => 'client_products',
    'GET /categories' => 'client_categories',
    'GET /brands' => 'client_brands',
    'GET /product' => 'client_product',
    'GET /cart' => 'client_cart',
    'POST /cart/add' => 'client_cart_add',
    'POST /cart/update' => 'client_cart_update',
    'POST /cart/remove' => 'client_cart_remove',
    'POST /cart/clear' => 'client_cart_clear',
    'GET /checkout' => 'client_checkout',
    'POST /checkout' => 'client_place_order',
    'GET /orders' => 'client_orders',
    'GET /profile' => 'client_profile',
    'POST /profile' => 'client_profile_update',

    'GET /login' => 'auth_login_form',
    'POST /login' => 'auth_login',
    'GET /register' => 'auth_register_form',
    'POST /register' => 'auth_register',
    'GET /logout' => 'auth_logout',

    'GET /admin' => 'admin_dashboard',
    'GET /admin/categories' => 'admin_categories',
    'POST /admin/categories/save' => 'admin_category_save',
    'POST /admin/categories/delete' => 'admin_category_delete',
    'GET /admin/brands' => 'admin_brands',
    'POST /admin/brands/save' => 'admin_brand_save',
    'POST /admin/brands/delete' => 'admin_brand_delete',
    'GET /admin/products' => 'admin_products',
    'POST /admin/products/save' => 'admin_product_save',
    'POST /admin/products/delete' => 'admin_product_delete',
    'GET /admin/customers' => 'admin_customers',
    'GET /admin/orders' => 'admin_orders',
    'GET /admin/order' => 'admin_order_show',
    'POST /admin/orders/status' => 'admin_order_status',
];

$handler = $routes[$method . ' ' . $path] ?? null;

if ($handler && function_exists($handler)) {
    $handler();
    exit;
}

http_response_code(404);
render_layout('Page introuvable', '<div class="empty-state"><h1>404</h1><p>La page demandée est introuvable.</p><a class="btn btn-primary" href="' . e(url('/')) . '">Retour accueil</a></div>');
