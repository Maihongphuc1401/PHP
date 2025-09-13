<?php
require_once("middleware/Auth.php"); 
checkUserLoggedIn();
checkAdminAccess();
// Kết nối cơ sở dữ liệu
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Kiểm tra kết nối
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Bộ lọc ban đầu
$filterArray = ["trash = 0"];  // Lọc các danh mục không bị xóa

// Tạo điều kiện WHERE
$whereString = "WHERE " . implode(" AND ", $filterArray);

// Phân trang
$categoriesPerPage = 9;  // Hiển thị 9 danh mục mỗi trang
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;  // Lấy trang hiện tại, mặc định là trang 1
$start = ($page - 1) * $categoriesPerPage;  // Xác định vị trí bắt đầu

// Truy vấn danh mục với phân trang và bộ lọc
$sql = "SELECT * FROM db_categories $whereString LIMIT $start, $categoriesPerPage";
$categories = $conn->query($sql);

// Tính tổng số danh mục để xác định tổng số trang
$sqlCount = "SELECT COUNT(*) AS total FROM db_categories $whereString";
$countResult = $conn->query($sqlCount);
$totalRow = $countResult->fetch_assoc();
$totalCategories = $totalRow['total'];  // Tổng số danh mục

// Tính số trang
$totalPages = ceil($totalCategories / $categoriesPerPage);

?>

<?php
ob_start();
?>
<div class="card">
<!-- /.card-header -->
  <p class="bg-info"><?php if(isset($_SESSION['message'])) echo $_SESSION['message']; unset($_SESSION['message']);?></p>
<div class="card-body">
  <table id="example2" class="table table-bordered table-hover">
    <thead>
      <tr>
        <th>STT</th>
        <th>Category Name</th>
        <th>Alias</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($categories as $category): ?>
        <tr>
          <td><?php echo $category['cat_id']; ?></td>
          <td><?php echo $category['cat_name']; ?></td>
          <td><?php echo $category['alias']; ?></td>
          <td>
            <a href="<?php echo BASE_URL ?>admin/category/toggle?cat_id=<?php echo $category['cat_id']; ?>">
            <?php if ($category['status'] == 1): ?>
              <i class="far fa-eye"></i>
            <?php else: ?>
              <i class="fas fa-eye-slash"></i>
            <?php endif; ?>
            </a>
          </td>
          <td>
            <a href="../admin/category/detail?cat_id=<?php echo $category['cat_id']; ?>"><i
                class="far fa-folder-open btn btn-info mx-2"></i></a>
            <a href="../admin/category/edit?cat_id=<?php echo $category['cat_id']; ?>"><i
                class="far fa-edit btn btn-warning mx-2"></i></a>
            <a href="../admin/category/delete?cat_id=<?php echo $category['cat_id']; ?>"><i
                class="fas fa-trash-alt btn btn-danger mx-2"></i></a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <!-- Phân trang -->
  <div class="pagination">
    <?php if ($page > 1): ?>
      <a href="?page=<?php echo $page - 1; ?>" class="btn btn-primary">Previous</a>
    <?php endif; ?>

    <?php
    // Hiển thị các số trang
    for ($i = 1; $i <= $totalPages; $i++) {
      echo '<a href="?page=' . $i . '" class="btn btn-secondary mx-1 ' . ($i == $page ? 'active' : '') . '">' . $i . '</a>';
    }
    ?>

    <?php if ($page < $totalPages): ?>
      <a href="?page=<?php echo $page + 1; ?>" class="btn btn-primary">Next</a>
    <?php endif; ?>
  </div>
</div>
<!-- /.card-body -->
</div>


<?php
$title = "Category List";
$content = ob_get_clean();
require_once("admin/layouts/layout1.php");
?>
