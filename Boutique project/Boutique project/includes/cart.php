<?php
/**
 * Cart Management - Session + Cookie based persistent cart
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class Cart {

    private static $cookieName = 'boutique_cart';
    private static $cookieDuration = 60 * 60 * 24 * 30; // 30 days

    /**
     * Initialize cart from cookie if session is empty
     */
    public static function init() {
        if (!isset($_SESSION['cart'])) {
            if (isset($_COOKIE[self::$cookieName])) {
                $data = json_decode($_COOKIE[self::$cookieName], true);
                $_SESSION['cart'] = is_array($data) ? $data : [];
            } else {
                $_SESSION['cart'] = [];
            }
        }
    }

    /**
     * Persist cart to cookie
     */
    private static function persist() {
        setcookie(
            self::$cookieName,
            json_encode($_SESSION['cart']),
            time() + self::$cookieDuration,
            '/',
            '',
            false,
            true // httponly
        );
    }

    /**
     * Add item to cart
     */
    public static function add($produit_id, $quantite = 1, $pdo = null) {
        self::init();

        // Check stock if pdo available
        if ($pdo) {
            $stmt = $pdo->prepare("SELECT stock, nom, prix FROM produits WHERE id = ?");
            $stmt->execute([$produit_id]);
            $produit = $stmt->fetch();
            if (!$produit || $produit['stock'] < 1) {
                return ['success' => false, 'message' => 'Produit non disponible ou rupture de stock.'];
            }
            $currentQty = isset($_SESSION['cart'][$produit_id]) ? $_SESSION['cart'][$produit_id]['quantite'] : 0;
            if ($currentQty + $quantite > $produit['stock']) {
                return ['success' => false, 'message' => 'Stock insuffisant. Disponible : ' . $produit['stock']];
            }
        }

        if (isset($_SESSION['cart'][$produit_id])) {
            $_SESSION['cart'][$produit_id]['quantite'] += $quantite;
        } else {
            $_SESSION['cart'][$produit_id] = ['quantite' => $quantite];
        }

        self::persist();
        return ['success' => true, 'message' => 'Produit ajouté au panier.'];
    }

    /**
     * Update quantity of an item
     */
    public static function update($produit_id, $quantite, $pdo = null) {
        self::init();

        if ($quantite <= 0) {
            return self::remove($produit_id);
        }

        if ($pdo) {
            $stmt = $pdo->prepare("SELECT stock FROM produits WHERE id = ?");
            $stmt->execute([$produit_id]);
            $produit = $stmt->fetch();
            if ($produit && $quantite > $produit['stock']) {
                return ['success' => false, 'message' => 'Stock insuffisant.'];
            }
        }

        if (isset($_SESSION['cart'][$produit_id])) {
            $_SESSION['cart'][$produit_id]['quantite'] = (int)$quantite;
            self::persist();
        }

        return ['success' => true, 'message' => 'Panier mis à jour.'];
    }

    /**
     * Remove item from cart
     */
    public static function remove($produit_id) {
        self::init();
        unset($_SESSION['cart'][$produit_id]);
        self::persist();
        return ['success' => true, 'message' => 'Produit retiré du panier.'];
    }

    /**
     * Clear entire cart
     */
    public static function clear() {
        $_SESSION['cart'] = [];
        setcookie(self::$cookieName, '', time() - 3600, '/');
    }

    /**
     * Get cart count (total items)
     */
    public static function count() {
        self::init();
        return array_sum(array_column($_SESSION['cart'], 'quantite'));
    }

    /**
     * Get full cart with product details from DB
     */
    public static function getItems($pdo) {
        self::init();
        if (empty($_SESSION['cart'])) return [];

        $ids = array_keys($_SESSION['cart']);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("SELECT id, nom, prix, stock, image FROM produits WHERE id IN ($placeholders)");
        $stmt->execute($ids);
        $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $items = [];
        foreach ($produits as $p) {
            $qty = $_SESSION['cart'][$p['id']]['quantite'];
            $items[] = [
                'id'          => $p['id'],
                'nom'         => $p['nom'],
                'prix'        => $p['prix'],
                'image'       => $p['image'],
                'stock'       => $p['stock'],
                'quantite'    => $qty,
                'sous_total'  => round($p['prix'] * $qty, 2),
            ];
        }
        return $items;
    }

    /**
     * Compute total (optionally apply promo)
     */
    public static function getTotal($pdo, $reduction = 0) {
        $items = self::getItems($pdo);
        $total = array_sum(array_column($items, 'sous_total'));
        if ($reduction > 0) {
            $total = max(0, $total - ($total * $reduction / 100));
        }
        return round($total, 2);
    }
}
?>
