<?php
if(isset($_GET['product_id']))
{
    $sql="update db_products set trash='0' where product_id=".$_GET['product_id'];
    if($db->query($sql))
    {
        $_SESSION['message']='Restore success';
    }
    else
    $_SESSION['message']= 'Restore fail';
}
header("location: ".BASE_URL."admin/product");
?>