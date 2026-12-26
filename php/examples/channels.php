<?php
require __DIR__ . "/../Samaritan.php";

$api = new Samaritan("YOUR_TOKEN");

print_r($api->getChannelsSearch(["sort" => "cheapest", "limit" => 5]));
print_r($api->postChannelsSell(null, ["channel" => "mychannel", "price_ton" => 10, "designy" => false, "idempotency_key" => "channel-sell-1"]));
print_r($api->getChannelsMy());
print_r($api->patchChannelsMyListingId("LISTING_ID", null, ["price_ton" => 9, "designy" => true]));
print_r($api->postChannelsMyListingIdCheckOwnership("LISTING_ID"));
print_r($api->postChannelsMyListingIdCancel("LISTING_ID"));
print_r($api->postChannelsListingIdBuy("LISTING_ID", null, ["username" => "username", "idempotency_key" => "channel-buy-1"]));
