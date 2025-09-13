<?php
$title = 'Danh sách sản phẩm';
require_once("site/pages/cart/countcart.php");
ob_start();
?>
<!-- Breadcrumb Start -->
<div class="container-fluid">
    <div class="row px-xl-5">
        <div class="col-12">
            <nav class="breadcrumb bg-light mb-30">
                <a class="breadcrumb-item text-dark" href="#">Home</a>
                <a class="breadcrumb-item text-dark" href="#">Shop</a>
                <span class="breadcrumb-item active">Shopping Cart</span>
            </nav>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->


<!-- Cart Start -->
<div class="container-fluid">
    <div class="row px-xl-5">
        <div class="col-lg-8 table-responsive mb-5">
            <table class="table table-light table-borderless table-hover text-center mb-0">
                <thead class="thead-dark">
                    <tr>
                        <th>STT</th>
                        <th>Products</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Remove</th>
                    </tr>
                </thead>
                <tbody class="align-middle">
                    <?php
                    // Kiểm tra nếu giỏ hàng có tồn tại và không rỗng
                    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                        $i = 0;
                        foreach ($_SESSION['cart'] as $id=>$product):
                    ?>
                    <tr>
                        <form action="update_cart" method="post">
                            <input type="hidden" name="id" value="<?php echo $id;?>">
                        <td><?php $i++; echo $i; ?></td>
                        <td class="align-middle"><?php echo $product['name']; ?></td>
                        <td class="align-middle"><?php echo number_format($product['price'], 2, '.', ',') . " VND"; ?></td>
                        <td class="align-middle">
                            <form action="update_cart.php" method="POST"> <!-- Cập nhật số lượng -->
                                <div class="input-group quantity mx-auto" style="width: 100px;">
                                    <div class="input-group-btn">
                                        <button class="btn btn-sm btn-primary btn-minus" type="submit" name="action" value="decrease">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </div>
                                    <input name="quantity" type="text" min="1" max="20" class="form-control form-control-sm bg-secondary border-0 text-center" value="<?php echo $product['quantity']; ?>" >
                                    <div class="input-group-btn">
                                        <button class="btn btn-sm btn-primary btn-plus" type="submit" name="action" value="increase">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </td>
                        <td class="align-middle"><?php echo number_format($product['price'] * $product['quantity'], 2, '.', ',') . " VND"; ?></td>
                        <td class="align-middle">
                            <a href="delcart?remove=<?php echo $id; ?>">
                                <button  class="btn btn-sm btn-danger">
                                    <i class="fa fa-times"></i>
                                </button>
                        </td>
                        </form>
                    </tr>
                    <?php 
                        endforeach; 
                    } else {
                        echo '<tr><td colspan="6">Giỏ hàng của bạn đang trống.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <div class="col-lg-4">
            <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Cart Summary</span></h5>
            <div class="bg-light p-30 mb-5">
                <div class="border-bottom pb-2">
                    <div class="d-flex justify-content-between mb-3">
                        <h6>Subtotal</h6>
                        <h6><?php echo number_format(getCartTotal(), 2, '.', ',') . " VND"; ?></h6> <!-- Hiển thị tổng giỏ hàng -->
                    </div>
                    <div class="d-flex justify-content-between">
                        <h6 class="font-weight-medium">Shipping</h6>
                        <h6 class="font-weight-medium">10.00 VND</h6> <!-- Giá ship tạm thời -->
                    </div>
                </div>
                <div class="pt-2">
                    <div class="d-flex justify-content-between mt-2">
                        <h5>Total</h5>
                        <h5><?php echo number_format(getCartTotal() + 10, 2, '.', ',') . " VND"; ?></h5> <!-- Tổng cộng -->
                    </div>
                    <a href="checkout">
                    <button class="btn btn-block btn-primary font-weight-bold my-3 py-3">Proceed To Checkout</button>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Cart End -->
<?php
$content = ob_get_clean();
require_once("site/layouts/layout2.php");
?>
