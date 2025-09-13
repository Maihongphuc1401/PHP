<?php 
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}

function addToCart($productId, $productName, $productPrice, $quantity = 1) {
    // Kiểm tra nếu giỏ hàng chưa tồn tại, khởi tạo nó là mảng trống
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Kiểm tra xem sản phẩm đã có trong giỏ hàng chưa
    if (isset($_SESSION['cart'][$productId])) {
        // Nếu có, cập nhật số lượng sản phẩm
        $_SESSION['cart'][$productId]['quantity'] += $quantity;
    } else {
        // Nếu chưa có, thêm mới sản phẩm vào giỏ hàng
        $_SESSION['cart'][$productId] = [
            'name' => $productName,
            'price' => $productPrice,
            'quantity' => $quantity,
        ];
    }

    // Lưu thông báo để hiển thị cho người dùng
    $_SESSION['message'] = "Sản phẩm '$productName' đã được thêm vào giỏ hàng thành công!";
    $_SESSION['message_type'] = "success";




    // Chuyển hướng người dùng về trang trước đó
    $referer = $_SERVER['HTTP_REFERER'];
    header("Location: $referer");
    exit;
}

if(isset($_GET['id'])&& isset($_GET['product_name'])&& isset($_GET['price'])){
    $producId = $_GET['id'];
    $productName = $_GET['product_name'];
    $productPrice =$_GET['price'];


    addToCart($producId,$productName,$productPrice);
}
?>
