<?php
require_once("middleware/Auth.php"); 
checkUserLoggedIn();
checkAdminAccess();
if(isset($_GET['product_id']))
{
    $sql="delete from db_products  where product_id=".$_GET['product_id'];
    if($db->query($sql))
    {
        $_SESSION['message']='Remove success';
    }
    else
    $_SESSION['message']= 'Remove fail';
}
header("location: ".BASE_URL."admin/product");
?>