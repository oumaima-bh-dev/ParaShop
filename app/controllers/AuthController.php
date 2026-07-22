<?php

declare(strict_types=1);

function auth_login_form(): void
{
    $content = '<div class="auth-shell">
<div class="auth-card mx-auto">
  <span class="auth-kicker">Espace s&eacute;curis&eacute;</span>
  <h1 class="h3 mb-2">Connexion</h1>
  <p class="text-muted mb-4">Acc&eacute;dez &agrave; votre compte client ou &agrave; votre espace administrateur.</p>
  <form method="post" action="' . e(url('/login')) . '">' . csrf_input() . '
    <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
    <div class="mb-3"><label class="form-label">Mot de passe</label><input class="form-control" type="password" name="password" required></div>
    <button class="btn btn-primary w-100">Se connecter</button>
  </form>
  <p class="mt-3 mb-0 text-center"><a href="' . e(url('/register')) . '">Cr&eacute;er un compte client</a></p>
</div>
</div>';
    render_layout('Connexion', $content);
}

function auth_login(): void
{
    verify_csrf();
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $user = one('SELECT * FROM users WHERE email = ? AND status = "active" LIMIT 1', [$email]);
    if (!$user || !password_verify($password, $user['password'])) {
        flash('danger', 'Identifiants incorrects.');
        redirect_to('/login');
    }
    login_user($user);
    flash('success', 'Bienvenue ' . $user['name'] . '.');
    redirect_to($user['role'] === 'admin' ? '/admin' : '/products');
}

function auth_register_form(): void
{
    $content = '<div class="auth-shell">
<div class="auth-card mx-auto">
  <span class="auth-kicker">Nouveau client</span>
  <h1 class="h3 mb-2">Cr&eacute;er un compte</h1>
  <p class="text-muted mb-4">Renseignez vos informations pour finaliser vos commandes plus rapidement.</p>
  <form method="post" action="' . e(url('/register')) . '">' . csrf_input() . '
    <div class="mb-3"><label class="form-label">Nom complet</label><input class="form-control" name="name" required></div>
    <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
    <div class="mb-3"><label class="form-label">T&eacute;l&eacute;phone</label><input class="form-control" name="phone" required></div>
    <div class="mb-3"><label class="form-label">Adresse</label><textarea class="form-control" name="address" rows="3" required></textarea></div>
    <div class="mb-3"><label class="form-label">Mot de passe</label><input class="form-control" type="password" name="password" minlength="8" required></div>
    <button class="btn btn-primary w-100">Cr&eacute;er mon compte</button>
  </form>
</div>
</div>';
    render_layout('Inscription', $content);
}

function auth_register(): void
{
    verify_csrf();
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $address = trim((string)($_POST['address'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || $address === '' || strlen($password) < 8) {
        flash('danger', 'Tous les champs sont requis et le mot de passe doit contenir 8 caractères minimum.');
        redirect_to('/register');
    }
    if (one('SELECT id FROM users WHERE email = ?', [$email])) {
        flash('danger', 'Cet email est déjà utilisé.');
        redirect_to('/register');
    }
    run_sql(
        'INSERT INTO users (name, email, password, role, phone, address, status, created_at, updated_at) VALUES (?, ?, ?, "customer", ?, ?, "active", NOW(), NOW())',
        [$name, $email, password_hash($password, PASSWORD_DEFAULT), $phone, $address]
    );
    $user = one('SELECT * FROM users WHERE id = ?', [(int)db()->lastInsertId()]);
    login_user($user);
    flash('success', 'Compte créé avec succès.');
    redirect_to('/checkout');
}

function auth_logout(): void
{
    logout_user();
    session_start();
    flash('success', 'Vous êtes déconnecté.');
    redirect_to('/');
}
