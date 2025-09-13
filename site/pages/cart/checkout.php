<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once("site/pages/cart/countcart.php");
require_once("lib/db.php");

// Kiểm tra nếu người dùng đã nhấn nút "Place Order"
if (isset($_POST['place_order'])) {
    // Lấy và làm sạch dữ liệu từ form
    $customerName = trim($_POST['customerName']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);

    // Kiểm tra tính hợp lệ của dữ liệu đầu vào
    if (empty($customerName) || empty($address) || empty($phone) || empty($email)) {
        $_SESSION['message'] = "Vui lòng điền đầy đủ thông tin!";
        header("Location: /checkout"); // Chuyển hướng lại trang checkout
        exit;
    }

    // Kiểm tra định dạng email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['message'] = "Email không hợp lệ!";
        header("Location: /checkout"); // Chuyển hướng lại trang checkout
        exit;
    }

    // Kiểm tra định dạng số điện thoại (ví dụ: bắt đầu bằng số 0 và có 10-11 chữ số)
    if (!preg_match('/^0\d{9,10}$/', $phone)) {
        $_SESSION['message'] = "Số điện thoại không hợp lệ!";
        header("Location: /checkout"); // Chuyển hướng lại trang checkout
        exit;
    }

    // Kiểm tra xem giỏ hàng có tồn tại trong session hay không
    if (empty($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['message'] = "Giỏ hàng trống, vui lòng thêm sản phẩm!";
        header("Location: /checkout"); // Chuyển hướng lại trang checkout
        exit;
    }

    // Lấy dữ liệu giỏ hàng từ session
    $cart = $_SESSION['cart'];

    // Tính tổng giá trị đơn hàng
    $totalAmount = 0;
    foreach ($cart as $product) {
        // Tính tổng tiền của mỗi sản phẩm trong giỏ hàng (giá * số lượng)
        $totalAmount += $product['price'] * $product['quantity'];
    }

    // Chuẩn bị dữ liệu đơn hàng
    $orderData = [
        'customer_name' => $customerName,
        'address' => $address,
        'phone' => $phone,
        'email' => $email,
        'total' => $totalAmount,
        'status' => '0', // Trạng thái đơn hàng (chờ xử lý)
        'created_at' => date('Y-m-d H:i:s')
    ];

    // Nếu người dùng đã đăng nhập, gán user_id vào đơn hàng
    if (isset($_SESSION['user_id'])) {
        $orderData['user_id'] = $_SESSION['user_id'];
    }

    // Chèn đơn hàng vào cơ sở dữ liệu
    $orderId = $db->insertRecord('db_orders', $orderData);

    // Kiểm tra nếu đơn hàng được tạo thành công
    if ($orderId) {
        // Lưu chi tiết đơn hàng vào bảng order_items
        foreach ($cart as $productId => $product) {
            // Chuẩn bị dữ liệu chi tiết đơn hàng
            $orderItemData = [
                'order_id' => $orderId,
                'product_id' => $productId,
                'quantity' => $product['quantity'],
                'price' => $product['price']
            ];
            
            // Chèn chi tiết đơn hàng vào bảng order_items
            $db->insertRecord('order_details', $orderItemData);
        }

        // Xóa giỏ hàng trong session sau khi đặt hàng thành công
        unset($_SESSION['cart']);
        
        // Lưu thông báo thành công vào session và chuyển hướng đến trang xác nhận
        $_SESSION['message'] = "Đơn hàng của bạn đã được đặt thành công!";
        header("Location: /confirm"); // Chuyển hướng đến trang xác nhận
        exit;
    } else {
        // Nếu có lỗi khi lưu đơn hàng
        $_SESSION['message'] = "Đặt hàng không thành công, vui lòng thử lại!";
        header("Location: /checkout"); // Chuyển hướng lại trang checkout
        exit;
    }
}

$title = 'Danh sách sản phẩm';
ob_start();
?>

<!-- Breadcrumb Start -->
<div class="container-fluid">
    <div class="row px-xl-5">
        <div class="col-12">
            <nav class="breadcrumb bg-light mb-30">
                <a class="breadcrumb-item text-dark" href="#">Home</a>
                <a class="breadcrumb-item text-dark" href="#">Shop</a>
                <span class="breadcrumb-item active">Checkout</span>
            </nav>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->

<!-- Checkout Start -->
<div class="container-fluid">
    <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Billing Address</span></h5>
    <form action="" method="post">
        <div class="row px-xl-5">
            <div class="col-lg-8">
                <div class="bg-light p-30 mb-5">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Fullname</label>
                            <input class="form-control" type="text" value="<?php if(isset($_SESSION['fullname'])) echo $_SESSION['fullname']; ?>" name="customerName" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Username</label>
                            <input name="userName" class="form-control" type="text" value="<?php if(isset($_SESSION['username'])) echo $_SESSION['username']; ?>" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Email</label>
                            <input required name="email" class="form-control" type="text" value="<?php if(isset($_SESSION['email'])) echo $_SESSION['email']; ?>">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Phone</label>
                            <input required name="phone" class="form-control" type="text" value="<?php if(isset($_SESSION['phone'])) echo $_SESSION['phone']; ?>">
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Address Line</label>
                            <input required name="address" class="form-control" type="text"value="<?php if(isset($_SESSION['address'])) echo $_SESSION['address']; ?>">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Order Total</span></h5>
                <div class="bg-light p-30 mb-5">
                    <div class="border-bottom">
                        <h6 class="mb-3">Products</h6>
                        <?php 
                        if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
                            foreach ($_SESSION['cart'] as $id => $product): ?>
                            <div class="d-flex justify-content-between">
                                <p><?php echo $product['name']; ?></p>
                                <p><?php echo number_format($product['price'], 2, '.', ',') . " VND"; ?></p>
                            </div>
                            <?php endforeach; 
                        }
                        ?>
                        <div class="d-flex justify-content-between">
                            <h6 class="font-weight-medium">Shipping</h6>
                            <h6 class="font-weight-medium">10.00 VND</h6>
                        </div>
                    </div>
                    <div class="pt-2">
                        <div class="d-flex justify-content-between mt-2">
                            <h5>Total</h5>
                            <h5><?php echo number_format(getCartTotal() + 10, 2, '.', ',') . " VND"; ?></h5> <!-- Tổng tiền bao gồm phí vận chuyển -->
                        </div>
                    </div>
                    <button type="submit" class="btn btn-block btn-primary font-weight-bold py-3" name="place_order">Place Order</button>
                </div>
            </div>
        </div>
    </form>
</div>
<!-- Checkout End -->

<?php
$content = ob_get_clean();
require_once("site/layouts/layout2.php");
?>
