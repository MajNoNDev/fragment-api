<?php
require __DIR__ . "/../Samaritan.php";

$api = new Samaritan("YOUR_TOKEN");

print_r($api->getTgGiftsWalletUsername("username"));
print_r($api->postTgGiftsWalletActivate(null, ["username" => "username", "idempotency_key" => "wallet-order-1"]));
