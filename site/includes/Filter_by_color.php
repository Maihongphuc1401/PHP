<?php
$filteArray=["trash=0","status=1"];
if (isset($_GET['categories'])) array_push($filteArray,' cat_id= ' . $_GET['categories']);
$whereString=" where ".implode(" and ",$filteArray);
$sql="Select * from db_products $whereString";
$products=$db->queryAll($sql);
?>
<div class="bg-light p-4 mb-30">
    <form action="product" method="get">
        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
            <input type="checkbox" class="custom-control-input" name="color[]" value="Black" id="color-1">
            <label class="custom-control-label" for="color-1">Black</label>
            <span class="badge border font-weight-normal">150</span>
        </div>
        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
            <input type="checkbox" class="custom-control-input" name="color[]" value="White" id="color-2">
            <label class="custom-control-label" for="color-2">White</label>
        </div>
        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
            <input type="checkbox" class="custom-control-input" name="color[]" value="Red" id="color-3">
            <label class="custom-control-label" for="color-3">Red</label>
        </div>
        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between mb-3">
            <input type="checkbox" class="custom-control-input" name="color[]" value="Blue" id="color-4">
            <label class="custom-control-label" for="color-4">Blue</label>
        </div>
        <div class="custom-control custom-checkbox d-flex align-items-center justify-content-between">
            <input type="checkbox" class="custom-control-input" name="color[]" value="Green" id="color-5">
            <label class="custom-control-label" for="color-5">Green</label>
            <span class="badge border font-weight-normal">168</span>
        </div>
        <input type="submit" value="Lọc">
    </form>
</div>
