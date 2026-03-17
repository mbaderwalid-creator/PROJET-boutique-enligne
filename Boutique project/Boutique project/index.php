<?php
$pageTitle = 'BoutiqueXO — Accueil';
$depth = 0;
require_once 'includes/header.php';

// Fetch featured products (latest 8)
$stmt = $pdo->query("SELECT p.*, c.nom AS categorie FROM produits p 
                     LEFT JOIN categories c ON p.categorie_id = c.id 
                     ORDER BY p.date_ajout DESC LIMIT 8");
$produits = $stmt->fetchAll();
?>

<!-- Hero -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <p class="text-uppercase" style="color:var(--warm);letter-spacing:3px;font-size:.8rem;margin-bottom:12px;">Nouvelle Collection</p>
                <h1 class="hero-title">Découvrez<br>notre boutique</h1>
                <p class="hero-sub">Des produits soigneusement sélectionnés,<br>livrés chez vous.</p>
                <a href="pages/catalogue.php" class="btn-hero">Voir le catalogue</a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="container mt-5">
    <h2 class="section-title">Nouveautés</h2>
    <div class="section-line"></div>

    <?php if (empty($produits)): ?>
        <div class="alert alert-info">Aucun produit disponible pour le moment.</div>
    <?php else: ?>
    <div class="row g-3">
        <?php foreach ($produits as $p): ?>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card">
                <?php if ($p['image'] && file_exists('uploads/' . $p['image'])): ?>
                    <img src="uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
                <?php else: ?>
                    <div class="img-placeholder">🛍</div>
                <?php endif; ?>
                <div class="card-body">
                    <?php if ($p['categorie']): ?>
                        <small style="color:var(--muted);font-size:.75rem;letter-spacing:.5px;text-transform:uppercase;"><?= htmlspecialchars($p['categorie']) ?></small>
                    <?php endif; ?>
                    <div class="card-title mt-1"><?= htmlspecialchars($p['nom']) ?></div>
                    <div class="product-price"><?= number_format($p['prix'], 2) ?> MAD</div>
                    <?php if ($p['stock'] <= 0): ?>
                        <span class="badge-stock-out">Rupture de stock</span>
                    <?php elseif ($p['stock'] <= 5): ?>
                        <span class="badge-stock-low">Plus que <?= $p['stock'] ?> en stock</span>
                    <?php endif; ?>
                    <button class="btn-add-cart" data-id="<?= $p['id'] ?>"
                        <?= $p['stock'] <= 0 ? 'disabled' : '' ?>>
                        <?= $p['stock'] <= 0 ? 'Indisponible' : 'Ajouter au panier' ?>
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="pages/catalogue.php" class="btn-hero">Voir tous les produits</a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
