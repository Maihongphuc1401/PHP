<?php 
function checkAdminAccess()
{
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    if(!isset($_SESSION['user_type'])||$_SESSION['user_type']!=='admin')
    {
        header('Location: /index.php');
        exit();
    }
}
 ?>
 <?php 
function checkUserLoggedIn()
{
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    if(!isset($_SESSION['user_id']))
    {
        header('Location: /user/login');
        exit();
    }
}
 ?>