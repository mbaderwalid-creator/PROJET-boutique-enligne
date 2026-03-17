<?php
$pageTitle = 'Mon Panier — BoutiqueXO';
$depth = 1;
require_once '../includes/header.php';
require_once '../includes/promo.php';

$items     = Cart::getItems($pdo);
$reduction = Promo::getActiveReduction();
$promoCode = Promo::getActiveCode();
$total_before = Cart::getTotal($pdo);
$total        = Cart::getTotal($pdo, $reduction);
?>

<div class="container mt-4">
    <h2 class="section-title">Mon Panier</h2>
    <div class="section-line"></div>

    <?php if (empty($items)): ?>
        <div class="text-center py-5">
            <div style="font-size:3rem;margin-bottom:16px;">🛒</div>
            <p style="color:var(--muted);font-size:1.05rem;">Votre panier est vide.</p>
            <a href="catalogue.php" class="btn-hero">Voir le catalogue</a>
        </div>
    <?php else: ?>

    <div class="row">
        <!-- Cart Items -->
        <div class="col-lg-8">
            <table class="table cart-table">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Prix unitaire</th>
                        <th>Quantité</th>
                        <th>Sous-total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                <tr class="cart-row" data-id="<?= $item['id'] ?>">
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <?php if ($item['image'] && file_exists('../uploads/' . $item['image'])): ?>
                                <img src="../uploads/<?= htmlspecialchars($item['image']) ?>"
                                     style="width:50px;height:50px;object-fit:cover;border-radius:2px;">
                            <?php else: ?>
                                <div style="width:50px;height:50px;background:var(--warm-lt);border-radius:2px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;">🛍</div>
                            <?php endif; ?>
                            <span style="font-weight:500;"><?= htmlspecialchars($item['nom']) ?></span>
                        </div>
                    </td>
                    <td><?= number_format($item['prix'], 2) ?> MAD</td>
                    <td>
                        <div class="qty-control">
                            <button class="btn-qty btn-qty-minus" type="button">−</button>
                            <input type="number" class="qty-input" data-id="<?= $item['id'] ?>"
                                   value="<?= $item['quantite'] ?>" min="0" max="<?= $item['stock'] ?>">
                            <button class="btn-qty btn-qty-plus" type="button">+</button>
                        </div>
                    </td>
                    <td>
                        <span class="sous-total" data-id="<?= $item['id'] ?>">
                            <?= number_format($item['sous_total'], 2) ?> MAD
                        </span>
                    </td>
                    <td>
                        <button class="btn-remove-item" data-id="<?= $item['id'] ?>"
                                style="background:none;border:none;color:var(--muted);cursor:pointer;font-size:1.1rem;"
                                title="Retirer">✕</button>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <a href="catalogue.php" style="font-size:.85rem;color:var(--muted);">← Continuer mes achats</a>
        </div>

        <!-- Summary -->
        <div class="col-lg-4">
            <div class="cart-summary">
                <h5>Résumé</h5>

                <div class="summary-row">
                    <span>Sous-total</span>
                    <span id="cart-total-before"><?= number_format($total_before, 2) ?> MAD</span>
                </div>

                <?php if ($reduction > 0): ?>
                <div class="summary-row" style="color:green;">
                    <span>Réduction <small id="promo-info">(<?= htmlspecialchars($promoCode) ?> : -<?= $reduction ?>%)</small></span>
                    <span>-<?= number_format($total_before - $total, 2) ?> MAD</span>
                </div>
                <?php endif; ?>

                <div class="summary-row summary-total">
                    <span>Total</span>
                    <span id="cart-total"><?= number_format($total, 2) ?> MAD</span>
                </div>

                <!-- Promo Code -->
                <form id="promo-form" class="mt-2">
                    <div class="promo-input">
                        <input type="text" id="promo-input" placeholder="CODE PROMO"
                               value="<?= htmlspecialchars($promoCode ?? '') ?>">
                        <button type="submit" class="btn-submit" style="width:auto;padding:8px 14px;font-size:.82rem;">
                            Appliquer
                        </button>
                    </div>
                    <?php if ($promoCode): ?>
                        <small style="color:green;" id="promo-info">
                            Code "<?= htmlspecialchars($promoCode) ?>" actif : -<?= $reduction ?>%
                        </small>
                    <?php else: ?>
                        <small id="promo-info" style="color:var(--muted);"></small>
                    <?php endif; ?>
                </form>

                <?php if (Auth::isLoggedIn()): ?>
                    <a href="checkout.php" class="btn-checkout">Passer la commande →</a>
                <?php else: ?>
                    <a href="login.php?redirect=checkout.php" class="btn-checkout">
                        Se connecter pour commander →
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php endif; ?>
</div>

<script>
// Override paths for api since we're in /pages/
const originalFetch = window.fetch;
document.addEventListener('DOMContentLoaded', function() {
    // Fix API path for pages subdirectory
    const script = document.createElement('script');
    script.textContent = `
        const _origFetch = window.fetch;
        window.fetch = function(url, opts) {
            if (url === 'api/cart.php') url = '../api/cart.php';
            return _origFetch(url, opts);
        };
    `;
    document.head.appendChild(script);
});
</script>

<?php require_once '../includes/footer.php'; ?>
