<?php
require __DIR__ . "/../Samaritan.php";

$api = new Samaritan("YOUR_TOKEN");

print_r($api->getPricesSingle(["product_type" => "ads", "amount" => 5]));
print_r($api->postFragment(null, ["type" => "ads", "username" => "channelname", "amount_ton" => 5, "idempotency_key" => "ads-order-1"]));
