<?php
require_once("middleware/Auth.php"); 
checkUserLoggedIn();
checkAdminAccess();

if (isset($_GET['cat_id'])) {
    // Get the category ID from the URL parameter
    $cat_id = $_GET['cat_id'];

    // Update the category's trash status to 1 (indicating deletion)
    $sql = "UPDATE db_categories SET trash = 1 WHERE cat_id = $cat_id";

    if ($db->query($sql)) {
        // Set a success message in the session
        $_SESSION['message'] = 'Delete success';
    } else {
        // Set an error message in the session
        $_SESSION['message'] = 'Delete fail';
    }
}

// Redirect back to the category list page
header("Location: " . BASE_URL . "admin/category");
exit();
?>
