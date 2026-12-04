<?php
if(!empty($_GET["transaction_id"])){
    $transaction_id = $_GET["transaction_id"];
    $amount = $_GET["amount"];

    $payment_verify_url = "https://raksmeypay.com/api/payment/verify/1dd411d7fbbed97524c738ad17a5e1be";
    $profile_key = "267546d28654ec9407fe703fbe0494ac7d082879bca5437e756bb6bc3dc6200f7e81a50ab83ee3c4";
    $hash = sha1($profile_key . $transaction_id);
    $data = [
        "transaction_id" => $transaction_id,
        "hash" => $hash
    ];
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $payment_verify_url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);
    $response = json_decode($response, 1);
    if(!empty($response["payment_status"]) && strtoupper($response["payment_status"]) == "SUCCESS" && $response["payment_amount"] == $amount){
        echo "<h1>Thank for you Payment</h1>";

        //Your code here

    }
}