<?php
header('Content-Type: application/json');

// 1. Chukuwa data kutoka Frontend
$phone = $_POST['phone'] ?? '';
$amount = $_POST['amount'] ?? '';

if (empty($phone) || empty($amount)) {
    echo json_encode(["status" => "FAILED", "message" => "Tafadhali jaza taarifa zote"]);
    exit;
}
 
// 2. Anda Data (Payload) ya kutuma kwa API
$payload = [
    "phone" => $phone,
    "amount" => $amount,
    "reference" => "REF_" . time()
];

// 3. Tuma data kwa API kutumia cURL (Hapa tunatuma kwenda mock_api.php yetu wenyewe)
$ch = curl_init("http://localhost/API/pay/mock_api.php");

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);//lazima pote
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json','Authorization: Bearer SAMPLE_SECRET_KEY_123']);

$api_response = curl_exec($ch);
curl_close($ch);

// 4. Rudi na majibu kwenda Frontend
echo  $api_response;

?>