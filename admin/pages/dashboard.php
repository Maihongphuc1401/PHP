<?php
require_once("middleware/Auth.php"); 
checkAdminAccess();
$title='Dashboard';
ob_start();
?>


<?php
$content = ob_get_clean();
require_once("admin/layouts/layout1.php");
?> 