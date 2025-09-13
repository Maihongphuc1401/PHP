<?php
require_once("middleware/Auth.php"); 
checkUserLoggedIn();
checkAdminAccess();
if(isset($_GET['product_id']))
{
    $sql="update db_products set trash='1' where product_id=".$_GET['product_id'];
    if($db->query($sql))
    {
        $_SESSION['message']='Delete success';
    }
    else
    $_SESSION['message']= 'Delete fail';
}
header("location: ".BASE_URL."admin/product");
?>