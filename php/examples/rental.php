<?php
require __DIR__ . "/../Samaritan.php";

$api = new Samaritan("YOUR_TOKEN");

print_r($api->getRentalNftsSearch(["collection" => "Loot Bag", "limit" => 5]));
print_r($api->getRentalUsernamesSearch(["limit" => 5]));
print_r($api->getRentalNumbersSearch(["limit" => 5]));
print_r($api->postRentalRent(null, ["category" => "nft", "item_id" => "ITEM_ID", "days" => 7, "customer_id" => "customer-1", "idempotency_key" => "rental-order-1"]));
print_r($api->postRentalExtend(null, ["rental_id" => "RENTAL_ID", "days" => 7, "idempotency_key" => "rental-extend-1"]));
print_r($api->getRentalMy());
print_r($api->getRentalRentalId("RENTAL_ID"));
print_r($api->postRentalConnect(null, ["rental_id" => "RENTAL_ID", "customer_id" => "customer-1"]));
print_r($api->getRentalConnectStatus(["rental_id" => "RENTAL_ID"]));
print_r($api->postRentalDisconnect(null, ["rental_id" => "RENTAL_ID"]));
print_r($api->postRentalRentalIdDisplay("RENTAL_ID", null, ["customer_id" => "customer-1"]));
print_r($api->postRentalRentalIdLoginCode("RENTAL_ID"));
print_r($api->postRentalRentalIdLoginCodeToggle("RENTAL_ID", null, ["enabled" => true]));
print_r($api->postRentalRentalIdTonconnect("RENTAL_ID"));
