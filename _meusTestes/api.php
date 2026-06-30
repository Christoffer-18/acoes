<?php

# require_once 'configAPI.php';

$token = 'SEU_TOKEN';
$ticker = 'ITUB4';
$url = "https://brapi.dev/api/quote/{$ticker}";

$curl = curl_init($url);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($curl, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer {$token}"
]);
$response = curl_exec($curl);

$data = json_decode($response, true);
echo "<pre>";
var_dump($response);
echo "</pre>";

?>