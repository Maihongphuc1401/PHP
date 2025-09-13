<?php 
session_start();
require_once("config.php");
require_once("route.php");
require_once("lib/db.php");
if (isset($_SERVER["REDIRECT_URL"])) $route= trim($_SERVER["REDIRECT_URL"],"/");
else $route= "/";
if(!array_key_exists($route,$routes)) echo"file not foud";
else require_once($routes[$route]);
?>