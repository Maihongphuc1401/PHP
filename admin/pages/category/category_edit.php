<?php
require_once("middleware/Auth.php"); 
checkUserLoggedIn();
checkAdminAccess();
require_once("./lib/alias.php");
require_once("./lib/upload.php");

$title = 'Edit category';
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Fetch categories for dropdown list (not deleted ones)
$filterArray = ["trash = 0"];
$whereString = "WHERE " . implode(" AND ", $filterArray);
$sql = "SELECT * FROM db_categories $whereString";
$categories = $conn->query($sql);

// Get the category details to edit
if (isset($_GET['cat_id'])) {
    $cat_id = $_GET['cat_id'];
    $sql = "SELECT * FROM db_categories WHERE cat_id = $cat_id";
    $result = $conn->query($sql);
    $category = $result->fetch_assoc();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cat_id = $_POST['cat_id'];
    $cat_name = trim($_POST['cat_name']);
    $alias = trim($_POST['alias']);
    $parent_id = $_POST['parent_id'];  
    $trash = $_POST['trash'] ?? 0;  
    $status = $_POST['status'];

    // Validate form fields
    if (empty($cat_name)) {
        $errors[] = "Tên danh mục là bắt buộc.";
    }

    if (empty($status)) {
        $errors[] = "Trạng thái là bắt buộc.";
    }

    // Handle image upload


    // Create alias if not provided
    if (empty($alias)) {
        $alias = createAlias($cat_name);
    }

    if (empty($errors)) {
        $data = [
            'cat_name' => $cat_name,
            'alias' => $alias,
            'parent_id' => $parent_id,
            'trash' => $trash,
            'status' => $status,
            'image' => $image_path
        ];

        // Update category in the database
        $updateSuccess = $db->updateRecord('db_categories', $data, $cat_id, 'cat_id');

        if ($updateSuccess) {
            echo "<div class='alert alert-success'>Danh mục đã được cập nhật thành công. ID danh mục: $cat_id</div>";
        } else {
            $errors[] = "Có lỗi khi cập nhật danh mục vào cơ sở dữ liệu.";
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
    <h2 class="text-center">Cập nhật danh mục</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" value="<?php echo $category['cat_id']; ?>" name="cat_id">

        <!-- Tên danh mục -->
        <div class="form-group">
            <label for="cat_name">Tên danh mục</label>
            <input type="text" class="form-control" id="cat_name" name="cat_name" value="<?php echo stripcslashes($category['cat_name']); ?>" required>
        </div>

        <!-- Alias -->
        <div class="form-group">
            <label for="alias">Alias (SEO)</label>
            <input type="text" class="form-control" id="alias" name="alias" value="<?php echo stripcslashes($category['alias']); ?>">
        </div>

        <!-- Danh mục cha -->
        <div class="form-group">
            <label for="parent_id">Danh mục cha</label>
            <select class="form-control" id="parent_id" name="parent_id">
                <option value="0">Không có</option>
                <?php foreach ($categories as $category_item): ?>
                    <option value="<?php echo $category_item['cat_id']; ?>" 
                        <?php if ($category['parent_id'] == $category_item['cat_id']) echo 'selected'; ?>>
                        <?php echo $category_item['cat_name']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Trạng thái -->
        <div class="form-group">
            <label for="status">Trạng thái</label>
            <select class="form-control" id="status" name="status" required>
                <option value="1" <?php if ($category['status'] == 1) echo 'selected'; ?>>Kích hoạt</option>
                <option value="0" <?php if ($category['status'] == 0) echo 'selected'; ?>>Tắt</option>
            </select>
        </div>

        <!-- Hình ảnh --

        <!-- Xóa (Trash) -->
        <div class="form-group">
            <label for="trash">Xóa</label>
            <select class="form-control" id="trash" name="trash">
                <option value="0" <?php if ($category['trash'] == 0) echo 'selected'; ?>>Không</option>
                <option value="1" <?php if ($category['trash'] == 1) echo 'selected'; ?>>Có</option>
            </select>
        </div>

        <!-- Nút Submit -->
        <button type="submit" class="btn btn-primary">Cập nhật danh mục</button>
    </form>
</div>
<?php
$content = ob_get_clean();
require_once("admin/layouts/layout1.php");
?>
