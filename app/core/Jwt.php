<?php

declare(strict_types=1);

function b64url(string $data): string
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function b64url_decode(string $data): string
{
    return base64_decode(strtr($data . str_repeat('=', (4 - strlen($data) % 4) % 4), '-_', '+/')) ?: '';
}

function jwt_create(array $payload): string
{
    $header = ['typ' => 'JWT', 'alg' => 'HS256'];
    $payload['iat'] = time();
    $payload['exp'] = time() + JWT_TTL_SECONDS;
    $segments = [
        b64url(json_encode($header, JSON_THROW_ON_ERROR)),
        b64url(json_encode($payload, JSON_THROW_ON_ERROR)),
    ];
    $signature = hash_hmac('sha256', implode('.', $segments), JWT_SECRET, true);
    $segments[] = b64url($signature);
    return implode('.', $segments);
}

function jwt_verify(string $token): ?array
{
    $parts = explode('.', $token);
    if (count($parts) !== 3) {
        return null;
    }
    [$header, $payload, $signature] = $parts;
    $expected = b64url(hash_hmac('sha256', $header . '.' . $payload, JWT_SECRET, true));
    if (!hash_equals($expected, $signature)) {
        return null;
    }
    $data = json_decode(b64url_decode($payload), true);
    if (!is_array($data) || (int)($data['exp'] ?? 0) < time()) {
        return null;
    }
    return $data;
}

function bearer_user(): ?array
{
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if (!preg_match('/Bearer\s+(.+)/i', $header, $matches)) {
        return null;
    }
    $payload = jwt_verify(trim($matches[1]));
    if (!$payload || empty($payload['sub'])) {
        return null;
    }
    return one('SELECT id, name, email, role, phone, address FROM users WHERE id = ? AND status = "active"', [(int)$payload['sub']]);
}
