<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/cart.php';
require_once __DIR__ . '/auth.php';
Cart::init();
$cartCount = Cart::count();
$isLoggedIn = Auth::isLoggedIn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'BoutiqueXO' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <?php $cssPath = (isset($depth) && $depth > 0) ? '../css/style.css' : 'css/style.css'; ?>
    <link rel="stylesheet" href="<?= $cssPath ?>">
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <?php $base = (isset($depth) && $depth > 0) ? '../' : ''; ?>
        <a class="navbar-brand" href="<?= $base ?>index.php">
            <span class="brand-x">X</span>O boutique
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= $base ?>index.php">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base ?>pages/catalogue.php">Catalogue</a></li>
            </ul>
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item">
                    <a class="nav-link cart-icon" href="<?= $base ?>pages/panier.php">
                        🛒 Panier
                        <?php if ($cartCount > 0): ?>
                            <span class="cart-badge"><?= $cartCount ?></span>
                        <?php endif; ?>
                    </a>
                </li>
                <?php if ($isLoggedIn): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= $base ?>pages/compte.php">👤 <?= htmlspecialchars($_SESSION['client_nom']) ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= $base ?>pages/logout.php">Déconnexion</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="btn btn-outline-dark btn-sm" href="<?= $base ?>pages/login.php">Connexion</a></li>
                    <li class="nav-item"><a class="btn btn-dark btn-sm" href="<?= $base ?>pages/register.php">Inscription</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="page-wrapper">
