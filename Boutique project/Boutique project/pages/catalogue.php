<?php
$pageTitle = 'Catalogue — BoutiqueXO';
$depth = 1;
require_once '../includes/header.php';

// ── Filters ─────────────────────────────────────────────────────────────────
$where   = ['1=1'];
$params  = [];

$prix_min = isset($_GET['prix_min']) && is_numeric($_GET['prix_min']) ? (float)$_GET['prix_min'] : null;
$prix_max = isset($_GET['prix_max']) && is_numeric($_GET['prix_max']) ? (float)$_GET['prix_max'] : null;
$cat_id   = isset($_GET['categorie']) && is_numeric($_GET['categorie']) ? (int)$_GET['categorie'] : null;
$search   = trim($_GET['search'] ?? '');

if ($prix_min !== null) { $where[] = 'p.prix >= ?'; $params[] = $prix_min; }
if ($prix_max !== null) { $where[] = 'p.prix <= ?'; $params[] = $prix_max; }
if ($cat_id)            { $where[] = 'p.categorie_id = ?'; $params[] = $cat_id; }
if ($search !== '')     { $where[] = 'p.nom LIKE ?'; $params[] = '%' . $search . '%'; }

$sql = "SELECT p.*, c.nom AS categorie FROM produits p 
        LEFT JOIN categories c ON p.categorie_id = c.id
        WHERE " . implode(' AND ', $where) . "
        ORDER BY p.date_ajout DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$produits = $stmt->fetchAll();

// Categories for sidebar
$cats = $pdo->query("SELECT * FROM categories ORDER BY nom")->fetchAll();
?>

<div class="container mt-4">
    <div class="row">
        <!-- Sidebar Filters -->
        <aside class="col-lg-3 mb-4">
            <div class="filter-panel">
                <h6>Filtrer</h6>
                <form method="GET">
                    <div class="mb-3">
                        <label class="form-label">Recherche</label>
                        <input type="text" name="search" class="form-control form-control-sm"
                               placeholder="Nom du produit…" value="<?= htmlspecialchars($search) ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catégorie</label>
                        <select name="categorie" class="form-select form-select-sm">
                            <option value="">Toutes</option>
                            <?php foreach ($cats as $c): ?>
                                <option value="<?= $c['id'] ?>" <?= $cat_id == $c['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Prix min (MAD)</label>
                        <input type="number" name="prix_min" class="form-control form-control-sm"
                               min="0" step="0.01" value="<?= $prix_min ?? '' ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Prix max (MAD)</label>
                        <input type="number" name="prix_max" class="form-control form-control-sm"
                               min="0" step="0.01" value="<?= $prix_max ?? '' ?>">
                    </div>

                    <button type="submit" class="btn-submit">Appliquer</button>
                    <a href="catalogue.php" class="d-block text-center mt-2"
                       style="font-size:.82rem;color:var(--muted);">Réinitialiser</a>
                </form>
            </div>
        </aside>

        <!-- Product Grid -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="section-title mb-0">Catalogue</h2>
                    <div class="section-line" style="margin-bottom:0"></div>
                </div>
                <small style="color:var(--muted)"><?= count($produits) ?> produit(s)</small>
            </div>

            <?php if (empty($produits)): ?>
                <div class="alert" style="background:var(--warm-lt);border:1px solid var(--border);border-radius:3px;">
                    Aucun produit ne correspond à vos critères.
                </div>
            <?php else: ?>
            <div class="row g-3">
                <?php foreach ($produits as $p): ?>
                <div class="col-6 col-md-4">
                    <div class="product-card">
                        <?php if ($p['image'] && file_exists('../uploads/' . $p['image'])): ?>
                            <img src="../uploads/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>">
                        <?php else: ?>
                            <div class="img-placeholder">🛍</div>
                        <?php endif; ?>
                        <div class="card-body">
                            <?php if ($p['categorie']): ?>
                                <small style="color:var(--muted);font-size:.72rem;letter-spacing:.5px;text-transform:uppercase;">
                                    <?= htmlspecialchars($p['categorie']) ?>
                                </small>
                            <?php endif; ?>
                            <div class="card-title mt-1"><?= htmlspecialchars($p['nom']) ?></div>
                            <?php if ($p['description']): ?>
                                <p style="font-size:.82rem;color:var(--muted);margin-bottom:0;">
                                    <?= htmlspecialchars(mb_substr($p['description'], 0, 70)) ?>…
                                </p>
                            <?php endif; ?>
                            <div class="product-price"><?= number_format($p['prix'], 2) ?> MAD</div>
                            <?php if ($p['stock'] <= 0): ?>
                                <span class="badge-stock-out">Rupture de stock</span>
                            <?php elseif ($p['stock'] <= 5): ?>
                                <span class="badge-stock-low">Plus que <?= $p['stock'] ?></span>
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
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
