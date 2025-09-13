<?php
require_once("middleware/Auth.php"); 
checkUserLoggedIn();
checkAdminAccess();
require_once("./lib/alias.php");
require_once("./lib/upload.php");

$title = 'Edit product';
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$filterArray = ["trash = 0"];

$whereString = "WHERE " . implode(" AND ", $filterArray);


$sql = "SELECT * FROM db_products $whereString";
$products = $conn->query($sql);

$filteArray = ["trash = 0"];
$whereString = "WHERE " . implode(" AND ", $filteArray);
$sql1 = "SELECT * FROM db_categories $whereString";
$categories = $db->queryAll($sql1);



if (isset($_GET['product_id'])) array_push($filteArray," `product_id`= '". $_GET["product_id"]."'");
$whereString=" where ".implode(" and ",$filteArray);
$sql="Select * from db_products $whereString";
$product=$db->queryFirst($sql);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id=$_POST['product_id'];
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
        $updateSuccess = $db->updateRecord('db_products', $data, $product_id,'product_id');

        if ($updateSuccess) {
            echo "<div class='alert alert-success'>Sản phẩm đã được cập nhật thành công. ID sản phẩm: $product_id</div>";
        } else {
            $errors[] = "Có lỗi khi cập nhật sản phẩm vào cơ sở dữ liệu.";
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
    <h2 class="text-center">Cập nhật sản phảm</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" value="<?php echo $product['product_id']; ?>" name="product_id">
        <!-- Tên sản phẩm -->
        <div class="form-group">
            <label for="product_name">Tên sản phẩm</label>
            <input type="text" class="form-control" id="product_name" name="product_name" value="<?php echo stripcslashes($product['product_name']); ?>" required>
        </div>

        <!-- Alias -->
        <div class="form-group">
            <label for="alias">Alias (SEO)</label>
            <input type="text" class="form-control" id="alias" name="alias" value="<?php echo stripcslashes($product['alias']); ?>">
        </div>

        <!-- Danh mục -->
        <div class="form-group">
            <label for="cat_id">Danh mục</label>
            <select class="form-control" id="cat_id" name="cat_id" required>
                <?php foreach($categories as $categorie): ?>
                    <option value="<?php echo $categorie['cat_id']; ?>">
                        <?php if($product['cat_id']==$categorie['cat_id']) echo "Selected"?>
                        <?php echo $categorie['cat_name']; ?></option>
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
            <textarea class="form-control" id="detail1" name="detail" rows="5"><?php echo $product['detail']; ?></textarea>
        </div>

        <!-- Giá -->
        <div class="form-group">
            <label for="price">Giá</label>
            <input type="number" class="form-control" id="price" name="price" step="0.01" value="<?php echo $product['price']; ?>" required>
        </div>

        <!-- Hình ảnh -->
        <div class="form-group">
            <label for="image">Hình ảnh</label>
            <input type="file" class="form-control-file" id="image" name="image">
            <div>
                <img  src="<?php echo BASE_URL ?>site/assets/image/<?php echo $product['image'];?>" class="img-fluid" style="width: 250px; height: 250px; alt="">
            </div>
        </div>

        <!-- Màu sắc -->
        <div class="form-group">
            <label for="color">Màu sắc</label>
            <input type="text" class="form-control" id="color" name="color" value="<?php echo stripcslashes($product['color']); ?>" required>
        </div>

        <!-- Trạng thái -->
        <div class="form-group">
        <label for="status">Trạng thái</label>
        <select class="form-control" id="status" name="status" required>
            <option value="1" <?php if($product['status'] == 1) echo 'selected'; ?>>Kích hoạt</option>
            <option value="0" <?php if($product['status'] == 0) echo 'selected'; ?>>Tắt</option>
        </select>
    </div>

        <div class="form-group">
            <label for="launch_day">Ngày ra mắt</label>
            <input type="datetime-local" class="form-control" id="launch_day" name="launch_day" value="<?php echo $product['launch_day']; ?>" required>
        </div>

        <!-- Số lượng -->
        <div class="form-group">
            <label for="quantity">Số lượng</label>
            <input type="number" class="form-control" id="quantity" name="quantity" value="<?php echo stripcslashes($product['quantity']); ?>"  required>
        </div>

        <!-- View -->
        <div class="form-group">
            <label for="view">Lượt xem</label>
            <input type="number" class="form-control" id="view" name="view" value="<?php echo stripcslashes($product['view']); ?>" >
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
       <button type="submit" class="btn btn-primary">Cập nhật sản phẩm</button>
</div>
<?php
$content = ob_get_clean();
require_once("admin/layouts/layout1.php");
?>