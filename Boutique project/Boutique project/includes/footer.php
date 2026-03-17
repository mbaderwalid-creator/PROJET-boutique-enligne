</div><!-- end page-wrapper -->

<footer class="site-footer mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5 class="footer-brand"><span class="brand-x">X</span>O boutique</h5>
                <p class="text-muted small">Votre boutique en ligne de confiance.</p>
            </div>
            <div class="col-md-4">
                <h6>Navigation</h6>
                <ul class="list-unstyled small">
                    <?php $base = (isset($depth) && $depth > 0) ? '../' : ''; ?>
                    <li><a href="<?= $base ?>index.php">Accueil</a></li>
                    <li><a href="<?= $base ?>pages/catalogue.php">Catalogue</a></li>
                    <li><a href="<?= $base ?>pages/panier.php">Panier</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6>Compte</h6>
                <ul class="list-unstyled small">
                    <li><a href="<?= $base ?>pages/login.php">Connexion</a></li>
                    <li><a href="<?= $base ?>pages/register.php">Créer un compte</a></li>
                    <li><a href="<?= $base ?>pages/compte.php">Mes commandes</a></li>
                </ul>
            </div>
        </div>
        <hr>
        <p class="text-center text-muted small mb-0">&copy; <?= date('Y') ?> BoutiqueXO — Tous droits réservés.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php $jsPath = (isset($depth) && $depth > 0) ? '../js/main.js' : 'js/main.js'; ?>
<script src="<?= $jsPath ?>"></script>
</body>
</html>
