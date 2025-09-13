<?php
require_once("middleware/Auth.php"); 
checkUserLoggedIn();
checkAdminAccess();

if(isset($_GET['cat_id']))
{
    $sql = "DELETE FROM db_categories WHERE cat_id = " . $_GET['cat_id'];
    
    if($db->query($sql))
    {
        $_SESSION['message'] = 'Remove success';
    }
    else
    {
        $_SESSION['message'] = 'Remove fail';
    }
}

header("location: ".BASE_URL."admin/category");
?>
