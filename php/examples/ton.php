<?php
require __DIR__ . "/../Samaritan.php";

$api = new Samaritan("YOUR_TOKEN");

print_r($api->postTonSend(null, ["recipient" => "username", "amount_ton" => 0.1, "idempotency_key" => "ton-order-1"]));
