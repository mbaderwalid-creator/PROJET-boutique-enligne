<?php
/**
 * Simple promo code system (stored as PHP array - can be moved to DB)
 */
class Promo {

    // Format: 'CODE' => reduction_percent
    private static $codes = [
        'BIENVENUE10' => 10,
        'ETE20'       => 20,
        'FIDELITE15'  => 15,
        'FLASH5'      => 5,
    ];

    public static function validate($code) {
        $code = strtoupper(trim($code));
        if (isset(self::$codes[$code])) {
            return ['valid' => true, 'reduction' => self::$codes[$code], 'code' => $code];
        }
        return ['valid' => false, 'message' => 'Code promo invalide.'];
    }

    public static function applyToSession($code) {
        $result = self::validate($code);
        if ($result['valid']) {
            $_SESSION['promo_code']      = $result['code'];
            $_SESSION['promo_reduction'] = $result['reduction'];
        }
        return $result;
    }

    public static function clearFromSession() {
        unset($_SESSION['promo_code'], $_SESSION['promo_reduction']);
    }

    public static function getActiveReduction() {
        return $_SESSION['promo_reduction'] ?? 0;
    }

    public static function getActiveCode() {
        return $_SESSION['promo_code'] ?? null;
    }
}
?>
