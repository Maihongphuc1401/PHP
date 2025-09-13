<?php 
function getCartItemCount()
{
    if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])){
        $totalItems = 0;
        foreach($_SESSION['cart'] as $product)
        {
            $totalItems+= $product['quantity'];
        }
        return $totalItems;
    }else
    {
        return 0;
    }
}
function getCartTotal()
{
    $total = 0;
    if(isset($_SESSION['cart'])&& !empty($_SESSION['cart'])){
        foreach($_SESSION['cart'] as $product)
        {
            $total+= $product['price']*$product['quantity'];
        }
        return $total;
    }else
    {
        return 0;
    }
}
?>