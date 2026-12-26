<?php
require __DIR__ . "/../Samaritan.php";

$api = new Samaritan("YOUR_TOKEN");

print_r($api->getNumbersSearch(["markets" => "fragment,getgems", "sort" => "cheapest", "limit" => 5]));
print_r($api->getPricesSingle(["product_type" => "number", "number" => "+88809476125"]));
print_r($api->postNumbersBuy(null, ["market" => "fragment", "number" => "+88809476125", "idempotency_key" => "number-order-1"]));
print_r($api->postNumbersRequestCode(null, ["code_request_id" => "CODE_REQUEST_ID"]));
