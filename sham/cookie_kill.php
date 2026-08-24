<?php
session_start();
setcookie("username","jina langu",time() + -60,"/");
session_destroy();
header("location:login.php");