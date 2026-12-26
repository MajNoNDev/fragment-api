<?php
require __DIR__ . "/../Samaritan.php";

$api = new Samaritan("YOUR_TOKEN");

print_r($api->postGiveawayCreate(null, ["type" => "stars", "channel" => "channelname", "amount" => 100, "winners" => 3, "idempotency_key" => "giveaway-order-1"]));
