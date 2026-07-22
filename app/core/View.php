<?php

declare(strict_types=1);

function view(string $name, array $data = []): string
{
    $file = dirname(__DIR__) . '/views/' . trim($name, '/') . '.php';
    if (!is_file($file)) {
        throw new RuntimeException('Vue introuvable : ' . $name);
    }

    extract($data, EXTR_SKIP);
    ob_start();
    include $file;
    return (string)ob_get_clean();
}

function render_view(string $title, string $view, array $data = [], string $scripts = ''): void
{
    render_layout($title, view($view, $data), $scripts);
}

function render_layout(string $title, string $content, string $scripts = ''): void
{
    $user = current_user();
    $isAdmin = is_admin();
    $nav = $isAdmin ? admin_nav() : client_nav();
    $flash = '';

    foreach (flashes() as $item) {
        $type = $item['type'] === 'danger' ? 'danger' : ($item['type'] === 'success' ? 'success' : 'warning');
        $flash .= '<div class="alert alert-' . e($type) . ' alert-dismissible fade show" role="alert">' . e($item['message']) . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }

    echo '<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>' . e($title) . ' - ' . APP_NAME . '</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="' . e(url('/assets/css/app.css')) . '" rel="stylesheet">
</head>
<body>
<div class="top-strip">
  <div class="container d-flex flex-wrap justify-content-between gap-2">
    <span>Livraison rapide partout au Maroc</span>
    <span>Besoin d&rsquo;aide : +212 6 24 23 77 64</span>
  </div>
</div>
<nav class="navbar navbar-expand-lg premium-navbar sticky-top">
  <div class="container">
    <a class="navbar-brand brand-lockup" href="' . e(url($isAdmin ? '/admin' : '/')) . '">
      <span class="brand-mark"><span></span><span></span><span></span><span></span></span>
      <span><strong>ParaShop</strong><small>Parapharmacie en ligne</small></span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="mainNav">
      ' . $nav . '
      <div class="ms-lg-auto d-flex flex-wrap gap-2 align-items-center nav-actions">';

    if (!$isAdmin) {
        echo '<a class="btn btn-cart position-relative" href="' . e(url('/cart')) . '">Panier <span class="badge cart-badge" id="cartCount">0</span></a>';
    }

    if ($user) {
        echo '<span class="user-pill">' . e($user['name']) . '</span><a class="btn btn-primary" href="' . e(url('/logout')) . '">D&eacute;connexion</a>';
    } else {
        echo '<a class="btn btn-primary" href="' . e(url('/login')) . '">Connexion</a>';
    }

    echo '</div></div></div></nav>
<main class="container app-main">' . $flash . $content . '</main>
' . site_footer($isAdmin) . '
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="' . e(url('/assets/js/app.js')) . '"></script>
' . $scripts . '
</body>
</html>';
}

function client_nav(): string
{
    return '<ul class="navbar-nav mx-lg-auto">
  <li class="nav-item"><a class="nav-link" href="' . e(url('/')) . '">Accueil</a></li>
  <li class="nav-item"><a class="nav-link" href="' . e(url('/products')) . '">Produits</a></li>
  <li class="nav-item"><a class="nav-link" href="' . e(url('/categories')) . '">Cat&eacute;gories</a></li>
  <li class="nav-item"><a class="nav-link" href="' . e(url('/brands')) . '">Marques</a></li>
  <li class="nav-item"><a class="nav-link" href="' . e(url('/orders')) . '">Mes commandes</a></li>
  <li class="nav-item"><a class="nav-link" href="' . e(url('/profile')) . '">Profil</a></li>
</ul>';
}

function admin_nav(): string
{
    return '<ul class="navbar-nav mx-lg-auto">
  <li class="nav-item"><a class="nav-link" href="' . e(url('/admin')) . '">Dashboard</a></li>
  <li class="nav-item"><a class="nav-link" href="' . e(url('/admin/products')) . '">Produits</a></li>
  <li class="nav-item"><a class="nav-link" href="' . e(url('/admin/categories')) . '">Cat&eacute;gories</a></li>
  <li class="nav-item"><a class="nav-link" href="' . e(url('/admin/brands')) . '">Marques</a></li>
  <li class="nav-item"><a class="nav-link" href="' . e(url('/admin/orders')) . '">Commandes</a></li>
  <li class="nav-item"><a class="nav-link" href="' . e(url('/admin/customers')) . '">Clients</a></li>
</ul>';
}

function site_footer(bool $isAdmin): string
{
    if ($isAdmin) {
        return '<footer class="site-footer compact-footer"><div class="container d-flex flex-wrap justify-content-between gap-2"><span>ParaShop Administration</span><span>Gestion parapharmacie, commandes et stocks</span></div></footer>';
    }

    return '<footer class="site-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="brand-lockup footer-brand">
          <span class="brand-mark"><span></span><span></span><span></span><span></span></span>
          <span><strong>ParaShop</strong><small>Parapharmacie en ligne</small></span>
        </div>
        <p class="mt-3 mb-0">Votre bien-&ecirc;tre, notre priorit&eacute;. Des produits s&eacute;lectionn&eacute;s avec soin et un parcours d&rsquo;achat simple.</p>
      </div>
      <div class="col-6 col-lg-2"><h3>Navigation</h3><a href="' . e(url('/')) . '">Accueil</a><a href="' . e(url('/products')) . '">Produits</a><a href="' . e(url('/cart')) . '">Panier</a></div>
      <div class="col-6 col-lg-2"><h3>Mon compte</h3><a href="' . e(url('/login')) . '">Connexion</a><a href="' . e(url('/orders')) . '">Mes commandes</a><a href="' . e(url('/profile')) . '">Mon profil</a></div>
      <div class="col-lg-4"><h3>Newsletter</h3><p>Recevez nos offres et nouveaut&eacute;s.</p><form class="newsletter-form"><input class="form-control" type="email" placeholder="Votre email"><button class="btn btn-pink" type="button">Envoyer</button></form></div>
    </div>
  </div>
</footer>';
}

function stat_card(string $label, string $value): string
{
    return '<div class="col-12 col-md-6 col-xl-3"><div class="stat-card"><span>' . e($label) . '</span><strong>' . e($value) . '</strong></div></div>';
}

function status_badge(string $status): string
{
    $labels = [
        'pending' => 'En attente',
        'confirmed' => 'Confirmée',
        'shipped' => 'Expédiée',
        'delivered' => 'Livrée',
        'cancelled' => 'Annulée',
        'active' => 'Actif',
        'inactive' => 'Inactif',
    ];

    $class = match ($status) {
        'delivered', 'active' => 'badge-soft-green',
        'cancelled', 'inactive' => 'badge-soft-pink',
        'shipped', 'confirmed' => 'badge-soft-yellow',
        default => 'badge-soft-cream',
    };

    return '<span class="badge ' . $class . '">' . e($labels[$status] ?? $status) . '</span>';
}
