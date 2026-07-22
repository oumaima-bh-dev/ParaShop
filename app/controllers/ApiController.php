<?php

declare(strict_types=1);

function api_json(mixed $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

function api_body(): array
{
    $data = json_decode(file_get_contents('php://input') ?: '{}', true);
    return is_array($data) ? $data : [];
}

function api_require_user(): array
{
    $user = bearer_user();
    if (!$user) {
        api_json(['error' => 'Token JWT invalide ou expiré.'], 401);
    }
    return $user;
}

function api_dispatch(string $method, string $path): void
{
    if ($method === 'POST' && $path === '/api/auth/login') {
        $body = api_body();
        $user = one('SELECT * FROM users WHERE email = ? AND status = "active"', [trim((string)($body['email'] ?? ''))]);
        if (!$user || !password_verify((string)($body['password'] ?? ''), $user['password'])) {
            api_json(['error' => 'Identifiants incorrects.'], 401);
        }
        api_json([
            'token' => jwt_create(['sub' => (int)$user['id'], 'role' => $user['role']]),
            'user' => ['id' => (int)$user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']],
        ]);
    }

    if ($method === 'GET' && $path === '/api/products') {
        $products = all_rows(
            'SELECT p.id, p.name, p.short_description, p.description, p.usage_advice, p.price, p.stock_quantity, p.image, c.name AS category, b.name AS brand
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE p.status = "active"
             ORDER BY p.name'
        );
        api_json(['data' => $products]);
    }

    if ($method === 'GET' && preg_match('#^/api/products/(\d+)$#', $path, $m)) {
        $product = one(
            'SELECT p.id, p.name, p.short_description, p.description, p.usage_advice, p.price, p.stock_quantity, p.image, c.name AS category, b.name AS brand
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN brands b ON b.id = p.brand_id
             WHERE p.id = ? AND p.status = "active"',
            [(int)$m[1]]
        );
        $product ? api_json(['data' => $product]) : api_json(['error' => 'Produit introuvable.'], 404);
    }

    if ($method === 'GET' && $path === '/api/orders') {
        $user = api_require_user();
        if ($user['role'] === 'admin') {
            $orders = all_rows('SELECT * FROM orders ORDER BY created_at DESC');
        } else {
            $orders = all_rows('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC', [(int)$user['id']]);
        }
        api_json(['data' => $orders]);
    }

    if ($method === 'POST' && $path === '/api/orders') {
        $user = api_require_user();
        $body = api_body();
        $cart = is_array($body['items'] ?? null) ? $body['items'] : [];
        $customer = [
            'name' => trim((string)($body['name'] ?? $user['name'])),
            'email' => trim((string)($body['email'] ?? $user['email'])),
            'phone' => trim((string)($body['phone'] ?? $user['phone'])),
            'address' => trim((string)($body['address'] ?? $user['address'])),
        ];
        $paymentMethod = (string)($body['payment_method'] ?? 'cash_on_delivery');
        try {
            $orderId = create_order_from_cart((int)$user['id'], $cart, $customer, $paymentMethod);
            api_json(['message' => 'Commande créée.', 'order_id' => $orderId], 201);
        } catch (Throwable $e) {
            api_json(['error' => $e->getMessage()], 422);
        }
    }

    api_json(['error' => 'Endpoint introuvable.'], 404);
}
