<?php

// Kết nối cơ sở dữ liệu
$host = DB_HOST; // Địa chỉ máy chủ
$user = DB_USER;      // Tên người dùng
$pass = DB_PASS;          // Mật khẩu (nếu có)
$dbname = DB_NAME; // Tên cơ sở dữ liệu
$conn = new mysqli($host, $user, $pass, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Bộ lọc ban đầu
$filterArray = ["trash = 0", "status = 1"];

function buildFilterParams($params) {
    $query = '';
    foreach ($params as $key => $value) {
        if ($key != 'page') {
            if (is_array($value)) {
                $value = implode(',', $value);
            }
            $query .= "&$key=" . urlencode($value);
        }
    }
    return $query;
}

// Bộ lọc theo danh mục
if (isset($_GET['categories'])) {
    $filterArray[] = 'cat_id = ' . (int)$_GET['categories'];
}

// Bộ lọc theo tìm kiếm
if (isset($_GET['keysearch'])) {
    $filterArray[] = "product_name LIKE '%" . $conn->real_escape_string($_GET['keysearch']) . "%'";
}
if (isset($_GET['categories']) && is_array($_GET['categories'])) {
    $categoriesString = implode(',', $_GET['categories']);
    $filterArray[] = "cat_id IN ($categoriesString)";
}

// Bộ lọc theo giá
if (isset($_GET['price'])) {
    $priceFilters = $_GET['price'];
    if (is_array($priceFilters)) {
        $priceConditions = [];
        foreach ($priceFilters as $price) {
            if ($price === 'all') {
                break;
            }
            list($minPrice, $maxPrice) = explode('-', $price);
            $priceConditions[] = "(price >= $minPrice AND price <= $maxPrice)";
        }
        if (!empty($priceConditions)) {
            $filterArray[] = "(" . implode(" OR ", $priceConditions) . ")";
        }
    } else {
        if ($priceFilters !== 'all') {
            list($minPrice, $maxPrice) = explode('-', $priceFilters);
            $filterArray[] = "(price >= $minPrice AND price <= $maxPrice)";
        }
    }
}


// Bộ lọc theo màu sắc
if (isset($_GET['color'])) {
    // Nếu color không phải là mảng, chuyển nó thành mảng
    $colors = is_array($_GET['color']) ? $_GET['color'] : [$_GET['color']];

    // Sử dụng array_map để bảo vệ tránh lỗi
    $colorCondition = "color IN ('" . implode("', '", array_map(function($color) use ($conn) {
        return $conn->real_escape_string($color);
    }, $colors)) . "')";
    
    $filterArray[] = $colorCondition;
}

// Tạo điều kiện WHERE
$whereString = "WHERE " . implode(" AND ", $filterArray);

// Phân trang
$productsPerPage = 9;  // Hiển thị 9 sản phẩm mỗi trang
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;  // Lấy trang hiện tại, mặc định là trang 1
$start = ($page - 1) * $productsPerPage;  // Xác định vị trí bắt đầu

// Truy vấn sản phẩm với phân trang và bộ lọc
$sql = "SELECT * FROM db_products $whereString LIMIT $start, $productsPerPage";
$products = $conn->query($sql);

// Tính tổng số sản phẩm để xác định tổng số trang
$sqlCount = "SELECT COUNT(*) AS total FROM db_products $whereString";
$countResult = $conn->query($sqlCount);
$totalRow = $countResult->fetch_assoc();
$totalProducts = $totalRow['total'];  // Tổng số sản phẩm

// Tính số trang
$totalPages = ceil($totalProducts / $productsPerPage);

?>

<?php
$title = "Danh Sach Trong San Pham";
ob_start();
?>

<div class="col-lg-9 col-md-8">
    <div class="row pb-3">
        <div class="col-12 pb-1">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <button class="btn btn-sm btn-light"><i class="fa fa-th-large"></i></button>
                    <button class="btn btn-sm btn-light ml-2"><i class="fa fa-bars"></i></button>
                </div>
                <div class="ml-2">
                    <div class="btn-group">
                        <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-toggle="dropdown">Sorting</button>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="#">Latest</a>
                            <a class="dropdown-item" href="#">Popularity</a>
                            <a class="dropdown-item" href="#">Best Rating</a>
                        </div>
                    </div>
                    <div class="btn-group ml-2">
                        <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-toggle="dropdown">Showing</button>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="#">10</a>
                            <a class="dropdown-item" href="#">20</a>
                            <a class="dropdown-item" href="#">30</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php 
        // Hiển thị các sản phẩm
        if ($products->num_rows > 0) {
            while ($product = $products->fetch_assoc()) {
                echo '<div class="col-lg-4 col-md-6 col-sm-6 pb-1">';
                echo '<div class="product-item bg-light mb-4">';
                echo '<a href="detail?product=' . $product['alias'] . '">';
                echo '<div class="product-img position-relative overflow-hidden">';
                echo '<img class="img-fluid w-100" src="site/assets/image/' . $product['image'] . '" alt="">';
                echo '</a>';
                echo '<div class="text-center py-4">';
                echo '<a class="h6 text-decoration-none text-truncate" href="detail?product=' . $product['alias'] . '">' . $product['product_name'] . '</a>';
                echo '<h5>$' . $product['price'] . '</h5>';
                echo '<div class="d-flex align-items-center justify-content-center mb-1">';
                echo '<small text="center" > Số lượng: ('.$product['quantity'].')</small>';
                echo '</div>';
              
                echo '</div>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo "Không có sản phẩm nào!";
        }
        ?>

        <!-- Phân trang -->
        <div class="col-12">
    <nav>
        <ul class="pagination justify-content-center">
            <!-- Trang trước -->
            <?php if ($page > 1): ?>
                <li class="page-item"><a class="page-link" href="?page=<?php echo $page - 1 . buildFilterParams($_GET); ?>">Previous</a></li>
            <?php else: ?>
                <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
            <?php endif; ?>

            <!-- Các trang -->
            <?php
            for ($i = 1; $i <= $totalPages; $i++) {
                echo $i == $page 
                    ? '<li class="page-item active"><a class="page-link" href="?page=' . $i . buildFilterParams($_GET) . '">' . $i . '</a></li>' 
                    : '<li class="page-item"><a class="page-link" href="?page=' . $i . buildFilterParams($_GET) . '">' . $i . '</a></li>';
            }
            ?>

            <!-- Trang tiếp theo -->
            <?php if ($page < $totalPages): ?>
                <li class="page-item"><a class="page-link" href="?page=<?php echo $page + 1 . buildFilterParams($_GET); ?>">Next</a></li>
            <?php else: ?>
                <li class="page-item disabled"><a class="page-link" href="#">Next</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</div>

    </div>
</div>
<?php
$content = ob_get_clean();
require_once("site/layouts/layout1.php");
?>
<h1 ></h1>