<?php
session_start();
session_destroy();
setcookie('boutique_cart', '', time() - 3600, '/');
header('Location: ../index.php');
exit;
?>