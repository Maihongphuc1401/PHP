<?php 
$sql="Select * from db_products where product_id='" .$_GET['product_id']."'";
$product= $db->queryFirst($sql);
$newStatus= $product['status'] ==1 ?0:1;
if(isset($_GET['product_id']))
{
    $sql="update db_products set status='$newStatus' where product_id=".$_GET['product_id'];
    if($db->query($sql))
    {
        $_SESSION['message']='Toggle status success';
    }
    else
    $_SESSION['message']= 'Toggle status fail';
}
header("location: ".BASE_URL."admin/product");
?>