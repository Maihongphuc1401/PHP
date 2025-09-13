<?php 
$sql="Select * from db_categories where cat_id='" .$_GET['cat_id']."'"; // Fetch the category by cat_id
$category = $db->queryFirst($sql); // Get the category data
$newStatus = $category['status'] == 1 ? 0 : 1; // Toggle status (1 -> 0, or 0 -> 1)

if(isset($_GET['cat_id'])) { // Check if cat_id is passed in the URL
    $sql = "UPDATE db_categories SET status='$newStatus' WHERE cat_id=" . $_GET['cat_id']; // Prepare the update query
    if ($db->query($sql)) { // If the query executes successfully
        $_SESSION['message'] = 'Toggle status success'; // Set success message
    } else { // If query execution fails
        $_SESSION['message'] = 'Toggle status fail'; // Set failure message
    }
}

header("location: " . BASE_URL . "admin/category"); // Redirect to the category management page
?>
