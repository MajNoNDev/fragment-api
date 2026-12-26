<?php
require __DIR__ . "/../Samaritan.php";

$api = new Samaritan("YOUR_TOKEN");

print_r($api->getPrices());
print_r($api->getPricesSingle(["product_type" => "stars", "quantity" => 100]));
print_r($api->getRecipient(["username" => "username"]));
print_r($api->postFragment(null, ["type" => "stars", "username" => "username", "amount" => 100, "idempotency_key" => "stars-order-1"]));
