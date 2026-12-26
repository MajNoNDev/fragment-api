<?php
require __DIR__ . "/../Samaritan.php";

$api = new Samaritan("YOUR_TOKEN");

print_r($api->getPricesSingle(["product_type" => "premium", "months" => 3]));
print_r($api->postFragment(null, ["type" => "premium", "username" => "username", "months" => 3, "idempotency_key" => "premium-order-1"]));
