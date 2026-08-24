<?php
session_start();
session_unset();
session_destroy();
session_abort();

setcookie("username",$_COOKIE['username'],time() + -36000,"/");
setcookie("role","admin",time() - 36000,"/");
header("location:login.php");

?>