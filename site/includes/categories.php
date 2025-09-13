<?php
$filteArray = ["trash = 0", "status = 1"];
$whereString = "WHERE " . implode(" AND ", $filteArray);
$sql = "SELECT * FROM db_categories $whereString";
$categories = $db->queryAll($sql); 
?>

<div class="container-fluid pt-5">
    <h2 class="section-title position-relative text-uppercase mx-xl-5 mb-4"><span class="bg-secondary pr-3">Phân loại</span></h2>
    <div class="row px-xl-5 pb-3">
        <?php foreach ($categories as $categorie): 
        
            $sql_count = "SELECT COUNT(*) FROM db_products WHERE cat_id = " . $categorie['cat_id'] . " AND status = 1 AND trash = 0";
            $result = $db->query($sql_count); 

            if ($result) {
                $count = $result->fetch_row()[0]; 
            } else {
                $count = 0;
            }
        ?>
            <div class="col-lg-3 col-md-4 col-sm-6 pb-1">
                <a class="text-decoration-none" href="product?categories=<?php echo $categorie['cat_id']; ?>">
                    <div class="cat-item d-flex align-items-center mb-4">
                        <div class="overflow-hidden" style="width: 100px; height: 100px;">
                            <img class="img-fluid" src="site/assets/image/<?php echo $categorie['image']; ?>" alt="<?php echo $categorie['cat_name']; ?>">
                        </div>
                        <div class="flex-fill pl-3">
                            <h6><?php echo $categorie['cat_name']; ?></h6>
                            <small class="text-body"><?php echo $count; ?> Sản Phẩm</small>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
