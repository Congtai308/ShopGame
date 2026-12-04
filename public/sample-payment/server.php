<?php
if (!empty($_POST["price"])) {

  $transaction_id = time();
  $amount         = $_POST["price"];

  $my_payment_url   = "https://raksmeypay.com/payment/request/1dd411d7fbbed97524c738ad17a5e1be";
  $profile_key      = "267546d28654ec9407fe703fbe0494ac7d082879bca5437e756bb6bc3dc6200f7e81a50ab83ee3c4";
  $success_url      = urlencode("http://localhost/sample-payment/payment_success.php?transaction_id=" . $transaction_id . "&amount=" . $amount);
  $hash             = sha1($profile_key . $transaction_id . $amount . $success_url);
  $parameters       = [
    "transaction_id" => $transaction_id,
    "amount"         => $amount,
    "success_url"    => $success_url,
    "hash"           => $hash,
  ];
  $queryString      = http_build_query($parameters);
  $payment_link_url = $my_payment_url . "?" . $queryString;
  echo json_encode(["success" => 1, "payment_link" => $payment_link_url]);
}
