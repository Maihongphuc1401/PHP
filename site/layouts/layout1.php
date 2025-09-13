<?php 
require_once("middleware/Auth.php"); 
checkUserLoggedIn();
require("site//includes//header.php");
?>
    <!-- Navbar Start -->
    
    <!-- Navbar End -->


    <!-- Breadcrumb Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-12">
                <nav class="breadcrumb bg-light mb-30">
                    <a class="breadcrumb-item text-dark" href="#">Home</a>
                    <a class="breadcrumb-item text-dark" href="#">Shop</a>
                    <span class="breadcrumb-item active">Shop List</span>
                </nav>
            </div>
        </div>
    </div>
    <!-- Breadcrumb End -->


    <!-- Shop Start --> <?php require("site//includes//search_sort.php") ?>
    <div class="container-fluid">
   
        <div class="row px-xl-5">
        
            <!-- Shop Sidebar Start -->
            <div class="col-lg-3 col-md-4">
           

                <!-- Price Start -->
                <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Filter by price</span></h5>
                <?php require("site/includes/Filter_by_price.php"); ?>
                <!-- Price End -->
                
                <!-- Color Start -->
                <h5 class="section-title position-relative text-uppercase mb-3"><span class="bg-secondary pr-3">Filter by color</span></h5>
                <?php require("site/includes/Filter_by_color.php"); ?>
                <!-- Color End -->

              
            </div>
            <!-- Shop Sidebar End -->
                <?php echo $content; ?>

            <!-- Shop Product Start -->
            
            <!-- Shop Product End -->
        </div>
    </div>
    <!-- Shop End -->


    <!-- Footer Start -->
    
        <!-- Fruits Shop End-->


        <!-- Footer Start -->
        <?php require("site//includes//footer.php")
                         ?>