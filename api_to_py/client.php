<?php
$data = [
    "name" =>"isaac",
    "password" => "isaac12"
];

$json_data = json_encode($data);
$ch = curl_init("http://127.0.0.1:5000/api/login");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Content-Length: " . strlen($json_data),
    "session-token: 0123456789"
]);

$response = curl_exec($ch);
curl_close($ch);
$clean_response = json_decode($response, true);
if(isset($clean_response)){
    echo "Response from API: ";
    print_r($clean_response);
}else{
    echo "No response from API.";
}

?>