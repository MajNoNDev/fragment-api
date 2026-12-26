<?php
require __DIR__ . "/../Samaritan.php";

$api = new Samaritan("YOUR_TOKEN");

print_r($api->getUsernamesSearch(["markets" => "fragment,getgems", "username" => "cool", "sort" => "cheapest", "limit" => 5]));
print_r($api->getPricesSingle(["product_type" => "username", "username" => "coolusername"]));
print_r($api->postUsernamesBuy(null, ["market" => "fragment", "username" => "coolusername", "recipient" => "username", "idempotency_key" => "username-order-1"]));
