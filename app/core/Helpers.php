<?php

declare(strict_types=1);

function request_path(): string
{
    $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $base = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $base = $base === '/' ? '' : rtrim($base, '/');
    if ($base !== '' && str_starts_with($uriPath, $base)) {
        $uriPath = substr($uriPath, strlen($base));
    }
    $path = '/' . trim($uriPath, '/');
    return $path === '/' ? '/' : rtrim($path, '/');
}

function base_url(): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $dir = $dir === '/' ? '' : rtrim($dir, '/');
    return $scheme . '://' . $host . $dir;
}

function url(string $path = ''): string
{
    return base_url() . ($path === '' || $path === '/' ? '' : '/' . ltrim($path, '/'));
}

function redirect_to(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function money(mixed $amount): string
{
    return number_format((float)$amount, 2, ',', ' ') . ' ' . APP_CURRENCY;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_input(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['_csrf'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['_csrf'] ?? '', $token)) {
        http_response_code(419);
        render_layout('Session expirée', '<div class="empty-state"><h1>Session expirée</h1><p>Rechargez la page puis réessayez.</p></div>');
        exit;
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function flashes(): array
{
    $items = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $items;
}

function like(string $value): string
{
    return '%' . str_replace(['%', '_'], ['\\%', '\\_'], trim($value)) . '%';
}

function paginate(int $total, int $page, int $perPage = 10): array
{
    $pages = max(1, (int)ceil($total / $perPage));
    $page = max(1, min($page, $pages));
    return ['total' => $total, 'page' => $page, 'pages' => $pages, 'per' => $perPage, 'offset' => ($page - 1) * $perPage];
}

function pagination(array $p, string $route, array $query = []): string
{
    if ($p['pages'] <= 1) {
        return '';
    }
    $html = '<nav><ul class="pagination pagination-sm">';
    for ($i = 1; $i <= $p['pages']; $i++) {
        $query['page'] = $i;
        $active = $i === $p['page'] ? ' active' : '';
        $html .= '<li class="page-item' . $active . '"><a class="page-link" href="' . e(url($route) . '?' . http_build_query($query)) . '">' . $i . '</a></li>';
    }
    return $html . '</ul></nav>';
}

function upload_product_image(?string $old = null): ?string
{
    if (empty($_FILES['image']['name'])) {
        return $old;
    }
    $file = $_FILES['image'];
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Image non téléversée.');
    }
    if (($file['size'] ?? 0) > UPLOAD_MAX_BYTES) {
        throw new RuntimeException('Image trop volumineuse.');
    }
    if (!class_exists('finfo')) {
        throw new RuntimeException('Extension fileinfo requise.');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Formats autorisés : JPG, PNG, WEBP.');
    }
    $dir = dirname(__DIR__, 2) . '/uploads/products';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
        throw new RuntimeException('Impossible d’enregistrer l’image.');
    }
    if ($old && str_starts_with($old, 'uploads/products/')) {
        $oldPath = dirname(__DIR__, 2) . '/' . $old;
        if (is_file($oldPath)) {
            unlink($oldPath);
        }
    }
    return 'uploads/products/' . $name;
}
