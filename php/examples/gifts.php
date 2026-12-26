<?php
require __DIR__ . "/../Samaritan.php";

$api = new Samaritan("YOUR_TOKEN");

print_r($api->getTgGiftsList());
print_r($api->getTgGiftsStickerGiftId("5170145012310081615"));
print_r($api->postTgGiftsSend(null, ["gift_id" => "5170145012310081615", "username" => "username", "idempotency_key" => "gift-order-1"]));
print_r($api->postTgGiftsReaction(null, ["post_link" => "t.me/channelname/123", "count" => 10, "idempotency_key" => "reaction-order-1"]));
print_r($api->getPricesSingle(["product_type" => "gift", "slug" => "LootBag-12504"]));
