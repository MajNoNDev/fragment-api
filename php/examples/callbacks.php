<?php
require __DIR__ . "/../Samaritan.php";

$api = new Samaritan("YOUR_TOKEN");

print_r($api->getCallbacks());
print_r($api->postCallbacks(null, ["url" => "https://example.com/webhook"]));
print_r($api->deleteCallbacksCallbackId("CALLBACK_ID"));
