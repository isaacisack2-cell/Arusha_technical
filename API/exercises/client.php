<?php
$data = [
    "name" => "juma",
    "password" => "isaac123",
    "age" => 20
];

$json_data = json_encode($data);
$ch = curl_init("http://127.0.0.1:5000/api/server");

curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
curl_setopt($ch,CURLOPT_POST,true);
curl_setopt($ch,CURLOPT_POSTFIELDS,$json_data);
curl_setopt($ch,CURLOPT_HTTPHEADER,['Content-Type:application/json']);

$returned_data = curl_exec($ch);
curl_close($ch);
$clean_data_returned = json_decode($returned_data,true);
echo "message from server 'status':".$clean_data_returned["status"];
echo "<br>";
echo "message".$clean_data_returned["message"];

?>