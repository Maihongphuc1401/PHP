<?php
require_once("middleware/Auth.php"); 
checkUserLoggedIn();
 require_once("site/includes/header.php"); 

echo $content;
require_once("site/includes/footer.php");?>