<?php
header('Content-Type: application/json');

// Soma JSON iliyotumwa kutoka pay.php kupitia cURL
$input_json = file_get_contents('php://input');
$data = json_decode($input_json, true);

// Igiza mchakato wa kuchakata malipo
if ($data && isset($data['amount']) && $data['amount'] > 0) {

    // Majibu yanayorudishwa kama malipo yamefanikiwa
    $response = [
        "status" => "SUCCESS",
        "message" => "Malipo ya TZS " . number_format($data['amount']) . " kutoka " . $data['phone'] . " yamefanikiwa!",
        "transaction_id" => "TXN" . rand(100000, 999999),
        "reference" => $data['reference']
    ];

} else {

    // Majibu yanayorudishwa kama kuna shida
    $response = [
        "status" => "FAILED",
        "message" => "Kiasi cha pesa si sahihi au kipo chini ya kiwango."
    ];

}

echo json_encode($response);
?>