<?php
require __DIR__ . "/../Samaritan.php";

$api = new Samaritan("YOUR_TOKEN");

print_r($api->postCashoutOrders(null, ["channel" => "mychannel", "idempotency_key" => "cashout-order-1"]));
print_r($api->getCashoutOrders());
print_r($api->getCashoutOrdersOrderId("ORDER_ID"));
print_r($api->postCashoutOrdersOrderIdCheckOwnership("ORDER_ID"));
print_r($api->postCashoutOrdersOrderIdCancel("ORDER_ID"));
