<?php
$routes = 
[
    "/" => "site/pages/others/home.php",
    "product" => "site/pages/product/product_list.php",
    "detail" => "site/pages/product/product_detail.php",
    'info'=>'site/pages/others/info.php',


    
    ''=> "site/pages/others/home.php",
    'admin/product' => 'admin/pages/product/product_list.php',
    'admin/product/add' => 'admin/pages/product/product_add.php',
    'admin/product/edit' => 'admin/pages/product/product_edit.php',
    'admin/product/delete' => 'admin/pages/product/product_delete.php',
    'admin/product/remove' => 'admin/pages/product/product_remove.php',
    'admin/product/trash' => 'admin/pages/product/product_trash.php',
    'admin/product/restore' => 'admin/pages/product/product_restore.php',
    'admin/product/detail' => 'admin/pages/product/product_detail.php',
    'admin/product/toggle' => 'admin/pages/product/product_toggle_status.php',
    'admin' => 'admin/pages/dashboard.php',

    'admin/category' => 'admin/pages/category/category_list.php',
    'admin/category/add' => 'admin/pages/category/category_add.php',
    'admin/category/edit' => 'admin/pages/category/category_edit.php',
    'admin/category/delete' => 'admin/pages/category/category_delete.php',
    'admin/category/remove' => 'admin/pages/category/category_remove.php',
    'admin/category/trash' => 'admin/pages/category/category_trash.php',


    'user/register' => 'site/pages/auth/register.php',
    'user/login' => 'site/pages/auth/login.php',
    'user/logout' => 'site/pages/auth/logout.php',
    'user/profile' => 'site/pages/auth/profile.php',
    'user/change_password' => 'site/pages/auth/change_password.php',



    'cart' => 'site/pages/cart/cart.php',
    'addcart' => 'site/pages/cart/addcart.php',
    'delcart' => 'site/pages/cart/delcart.php',
    'update_cart' => 'site/pages/cart/update_cart.php',
    'confirm' => 'site/pages/cart/confirm.php',
    'checkout' => 'site/pages/cart/checkout.php',

];
?>