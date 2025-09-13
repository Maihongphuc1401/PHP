<?php
require_once("middleware/Auth.php"); 
checkUserLoggedIn();
checkAdminAccess();
require_once("./lib/alias.php");
require_once("./lib/upload.php");

$title = 'Add category';

// Lọc các danh mục không bị xóa
$filteArray = ["trash = 0"];
$whereString = "WHERE " . implode(" AND ", $filteArray);
$sql = "SELECT * FROM db_categories $whereString";
$categories = $db->queryAll($sql);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Lấy và xử lý dữ liệu từ form
    $cat_name = trim($_POST['cat_name']);
    $alias = trim($_POST['alias']);
    $parent_id = $_POST['parent_id'];  
    $status = $_POST['status'];
    $trash = $_POST['trash'] ?? 0;  

    if (empty($cat_name)) {
        $errors[] = "Tên danh mục là bắt buộc.";
    }

    if (empty($status)) {
        $errors[] = "Trạng thái là bắt buộc.";
    }

    if (empty($alias)) {
        $alias = createAlias($cat_name);
    }


    if (empty($errors)) {
        $data = [
            'cat_name' => $cat_name,
            'alias' => $alias,
            'parent_id' => $parent_id,
            'status' => $status,
            'trash' => $trash,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        $inserted_id = $db->insertRecord('db_categories', $data);

        if ($inserted_id) {
            echo "<div class='alert alert-success'>Danh mục đã được thêm thành công. ID danh mục: $inserted_id</div>";
        } else {
            $errors[] = "Có lỗi khi thêm danh mục vào cơ sở dữ liệu.";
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
    <h2 class="text-center">Thêm danh mục mới</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        
        <!-- Tên danh mục -->
        <div class="form-group">
            <label for="cat_name">Tên danh mục</label>
            <input type="text" class="form-control" id="cat_name" name="cat_name" required>
        </div>

        <!-- Alias -->
        <div class="form-group">
            <label for="alias">Alias (SEO)</label>
            <input type="text" class="form-control" id="alias" name="alias">
        </div>

        <!-- Danh mục cha -->
        <div class="form-group">
            <label for="parent_id">Danh mục cha</label>
            <select class="form-control" id="parent_id" name="parent_id">
                <option value="0">Không có</option>
                <?php foreach($categories as $category): ?>
                    <option value="<?php echo $category['cat_id']; ?>"><?php echo $category['cat_name']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Trạng thái -->
        <div class="form-group">
            <label for="status">Trạng thái</label>
            <select class="form-control" id="status" name="status" required>
                <option value="1">Kích hoạt</option>
                <option value="0">Tắt</option>
            </select>
        </div>

        <!-- Hình ảnh -->
     

        <!-- Xóa (Trash) -->
        <div class="form-group">
            <label for="trash">Xóa</label>
            <select class="form-control" id="trash" name="trash">
                <option value="0">Không</option>
                <option value="1">Có</option>
            </select>
        </div>

        <!-- Nút Submit -->
        <button type="submit" class="btn btn-primary">Thêm danh mục</button>
    </form>
</div>
<?php
$content = ob_get_clean();
require_once("admin/layouts/layout1.php");
?>
