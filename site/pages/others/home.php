<?php 

ob_start();
?>

<?php 
require_once("site/includes/carousel.php");
require_once("site/includes/categories.php");
require_once("site/includes/top-view-products.php");
require_once("site/includes/new-products.php");
require_once("site/includes/offer.php");
require_once("site/includes/hot-products.php");
?>

<?php
$content =ob_get_clean();
require_once("site/layouts/layout2.php");
?>