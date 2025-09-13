<?php
$filteArray=["trash=0","status=1"];
if (isset($_GET['categories'])) array_push($filteArray,' cat_id= ' . $_GET['categories']);

$whereString=" where ".implode(" and ",$filteArray);
$sql="Select * from db_products $whereString";
$products=$db->queryAll($sql);
?>

<div class="bg-light p-4 mb-30">
    <form action="product" method="get" >
        
        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
            <input type="checkbox" class="custom-control-input" id="price-1" name="price[]" value="0-100">
            <label class="custom-control-label" for="price-1">$0 - $100</label>
        </div>
        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
            <input type="checkbox" class="custom-control-input" id="price-2" name="price[]" value="100-200">
            <label class="custom-control-label" for="price-2">$100 - $200</label>
        </div>
        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
            <input type="checkbox" class="custom-control-input" id="price-3" name="price[]" value="200-300">
            <label class="custom-control-label" for="price-3">$200 - $300</label>
        </div>
        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
            <input type="checkbox" class="custom-control-input" id="price-4" name="price[]" value="300-400">
            <label class="custom-control-label" for="price-4">$300 - $400</label>
        </div>
        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between">
            <input type="checkbox" class="custom-control-input" id="price-5" name="price[]" value="400-500">
            <label class="custom-control-label" for="price-5">$400 - $500</label>
        </div>
        <input type="submit" value="Lọc">
    </form>
</div>
