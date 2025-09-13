<?php 
$title='Danh sách sản phẩm';
ob_start();
?>



Đã đặt hàng thành công!


<?php
$content =ob_get_clean();
require_once("site/layouts/layout2.php");
?>