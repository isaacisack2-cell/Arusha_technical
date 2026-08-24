<?php
$data = [
    "name" => "isaac",
    "password" => "isaac123"
];
$json_data = json_encode($data);

$ch = curl_init("http://127.0.0.1:5000/api/server");
curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
curl_setopt($ch,CURLOPT_POST,true);
curl_setopt($ch,CURLOPT_POSTFIELDS,$json_data);
curl_setopt($ch,CURLOPT_HTTPHEADER,['content-type:application/json','token:isaacisack20']);

$response = curl_exec($ch);
curl_close($ch);
$python_response = json_decode($response);

echo "<h1>MESSAGE FROM SERVER </h1><br><h2>STATUS:{$python_response->status}</h2><br><h2>MESSAGE:{$python_response->message}</h2></br>";

?>