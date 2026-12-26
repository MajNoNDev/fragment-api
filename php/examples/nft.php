<?php
require __DIR__ . "/../Samaritan.php";

$api = new Samaritan("YOUR_TOKEN");

print_r($api->getNftsSearch(["markets" => "mrkt,portals,fragment,getgems", "collection" => "Loot Bag", "sort" => "cheapest", "limit" => 5]));
print_r($api->postNftsBuy(null, ["market" => "mrkt", "slug" => "LootBag-12504", "recipient" => "username", "idempotency_key" => "nft-order-1"]));
