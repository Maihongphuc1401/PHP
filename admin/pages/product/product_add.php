<?php
require_once("middleware/Auth.php"); 
checkUserLoggedIn();
checkAdminAccess();
require_once("./lib/alias.php");
require_once("./lib/upload.php");

$title = 'Add product';

// Lọc danh mục không bị xóa
$filteArray = ["trash = 0"];
$whereString = "WHERE " . implode(" AND ", $filteArray);
$sql = "SELECT * FROM db_categories $whereString";
$categories = $db->queryAll($sql);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Lấy và xử lý dữ liệu từ form
    $product_name = trim($_POST['product_name']);
    $alias = trim($_POST['alias']);
    $cat_id = $_POST['cat_id'];  
    $brand_id = $_POST['brand_id'];
    $detail = trim($_POST['detail']);
    $price = trim($_POST['price']);
    $trash = $_POST['trash'] ?? 0;  
    $status = $_POST['status'];
    $launch_day = $_POST['launch_day'];
    $view = trim($_POST['view'] ?? 0); 
    $color = trim($_POST['color'] ?? ''); 

    if (empty($product_name)) {
        $errors[] = "Tên sản phẩm là bắt buộc.";
    }

    if (empty($cat_id)) {
        $errors[] = "Danh mục là bắt buộc.";
    }

    if (empty($brand_id)) {
        $errors[] = "Thương hiệu là bắt buộc.";
    }

    if (empty($price)) {
        $errors[] = "Giá là bắt buộc.";
    }

    if (empty($status)) {
        $errors[] = "Trạng thái là bắt buộc.";
    }

    if (empty($launch_day)) {
        $errors[] = "Ngày ra mắt là bắt buộc.";
    }

    if (!is_numeric($price) || $price <= 0) {
        $errors[] = "Giá phải là một số hợp lệ và lớn hơn 0.";
    }

    if (!is_numeric($view) || $view < 0) {
        $errors[] = "Lượt xem phải là một số hợp lệ và không nhỏ hơn 0.";
    }

    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $imageInfo = getimagesize($_FILES['image']['tmp_name']);
        if ($imageInfo === false) {
            $errors[] = "File tải lên không phải là hình ảnh.";
        }
        if (!in_array($imageInfo['mime'], $allowedMimeTypes)) {
            $errors[] = "Chỉ cho phép tải lên các loại ảnh: JPEG, PNG, GIF.";
        }
        if ($_FILES['image']['size'] > 5 * 1024 * 1024) { 
            $errors[] = "Hình ảnh vượt quá 5MB.";
        }

        if (empty($errors)) {
            $uploadResult = uploadFile($_FILES['image'], 'site/assets/image/');
            if ($uploadResult !== false) {
                $image_path = $uploadResult;
            } else {
                $errors[] = 'Có lỗi xảy ra khi tải lên hình ảnh';
            }
        }
    }

    if (empty($alias)) {
        $alias = createAlias($product_name);
    }

    if (empty($errors)) {
        $data = [
            'product_name' => $product_name,
            'alias' => $alias,
            'cat_id' => $cat_id,
            'brand_id' => $brand_id,
            'detail' => $detail,
            'price' => $price,
            'image' => $image_path,
            'trash' => $trash,
            'status' => $status,
            'launch_day' => $launch_day,
            'view' => $view,
            'color' => $color  
        ];
        $inserted_id = $db->insertRecord('db_products', $data);

        if ($inserted_id) {
            echo "<div class='alert alert-success'>Sản phẩm đã được thêm thành công. ID sản phẩm: $inserted_id</div>";
        } else {
            $errors[] = "Có lỗi khi thêm sản phẩm vào cơ sở dữ liệu.";
        }
    }

    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo "<div class='alert alert-danger'>$error</div>";
        }
    }
}

ob_start();
?>
<div class="container m-5">
    <h2 class="text-center">Thêm sản phẩm mới</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        
        <!-- Tên sản phẩm -->
        <div class="form-group">
            <label for="product_name">Tên sản phẩm</label>
            <input type="text" class="form-control" id="product_name" name="product_name" required>
        </div>

        <!-- Alias -->
        <div class="form-group">
            <label for="alias">Alias (SEO)</label>
            <input type="text" class="form-control" id="alias" name="alias">
        </div>

        <!-- Danh mục -->
        <div class="form-group">
            <label for="cat_id">Danh mục</label>
            <select class="form-control" id="cat_id" name="cat_id" required>
                <?php foreach($categories as $categorie): ?>
                    <option value="<?php echo $categorie['cat_id']; ?>"><?php echo $categorie['cat_name']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Thương hiệu -->
        <div class="form-group">
            <label for="brand_id">Thương hiệu</label>
            <select class="form-control" id="brand_id" name="brand_id" required>
                <option value="1">Nike</option>
                <option value="2">Khác</option>
            </select>
        </div>

        <!-- Chi tiết sản phẩm -->
        <div class="form-group">
            <label for="detail">Chi tiết sản phẩm</label>
            <textarea class="form-control" id="detail" name="detail" rows="5"></textarea>
        </div>

        <!-- Giá -->
        <div class="form-group">
            <label for="price">Giá</label>
            <input type="number" class="form-control" id="price" name="price" step="0.01" required>
        </div>

        <!-- Hình ảnh -->
        <div class="form-group">
            <label for="image">Hình ảnh</label>
            <input type="file" class="form-control-file" id="image" name="image">
        </div>

        <!-- Màu sắc -->
        <div class="form-group">
            <label for="color">Màu sắc</label>
            <input type="text" class="form-control" id="color" name="color" required>
        </div>

        <!-- Trạng thái -->
        <div class="form-group">
            <label for="status">Trạng thái</label>
            <select class="form-control" id="status" name="status" required>
                <option value="1">Kích hoạt</option>
                <option value="0">Tắt</option>
            </select>
        </div>

        <div class="form-group">
            <label for="launch_day">Ngày ra mắt</label>
            <input type="datetime-local" class="form-control" id="launch_day" name="launch_day" required>
        </div>

        <!-- Số lượng -->
        <div class="form-group">
            <label for="quantity">Số lượng</label>
            <input type="number" class="form-control" id="quantity" name="quantity" required>
        </div>

        <!-- View -->
        <div class="form-group">
            <label for="view">Lượt xem</label>
            <input type="number" class="form-control" id="view" name="view" value="50" readonly>
        </div>

        <!-- Xóa (Trash) -->
        <div class="form-group">
            <label for="trash">Xóa</label>
            <select class="form-control" id="trash" name="trash">
                <option value="0">Không</option>
                <option value="1">Có</option>
            </select>
        </div>

        <!-- Nút Submit -->
        <button type="submit" class="btn btn-primary">Thêm sản phẩm</button>
    </form>
</div>
<?php
$content = ob_get_clean();
require_once("admin/layouts/layout1.php");
?>
