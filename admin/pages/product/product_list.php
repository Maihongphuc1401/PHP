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
$filterArray = ["trash = 0"];

// Tạo điều kiện WHERE
$whereString = "WHERE " . implode(" AND ", $filterArray);

// Phân trang
$productsPerPage = 9;  // Hiển thị 9 sản phẩm mỗi trang
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;  // Lấy trang hiện tại, mặc định là trang 1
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
ob_start();
?>
<div class="card" >
<!-- /.card-header -->
 <p class="bg-info"><?php if(isset($_SESSION['message'])) echo $_SESSION['message']; unset($_SESSION['message']);?></p>
<div class="card-body">
  <table id="example2" class="table table-bordered table-hover">
    <thead>
      <tr>
        <th>STT</th>
        <th>Product Name</th>
        <th>Image</th>
        <th>Price</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($products as $product): ?>
        <tr>
          <td><?php echo $product['product_id']; ?></td>
          <td><?php echo $product['product_name']; ?></td>
          <td><img class="img-fluid" style="width: 100px; height: 100px;"
              src="/site/assets/image/<?php echo $product['image']; ?>" alt=""></td>
          <td><?php echo $product['price']; ?></td>
          <td>
            <a href="<?php echo BASE_URL ?>admin/product/toggle?product_id=<?php echo $product['product_id']; ?>">
            <?php if ($product['status'] == 1): ?>
              <i class="far fa-eye"></i>
            <?php else: ?>
              <i class="fas fa-eye-slash"></i>
            <?php endif; ?>
            </a>
          </td>
          <td>
            <a href="../admin/product/detail?product_id=<?php echo $product['product_id']; ?>"><i
                class="far fa-folder-open btn btn-info mx-2"></i></a>
            <a href="../admin/product/edit?product_id=<?php echo $product['product_id']; ?>"><i
                class="far fa-edit btn btn-warning mx-2"></i></a>
            <a href="../admin/product/delete?product_id=<?php echo $product['product_id']; ?>"><i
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
$title = "Product List";
$content = ob_get_clean();
require_once("admin/layouts/layout1.php");
?>