<?php
require __DIR__ . "/../Samaritan.php";

$api = new Samaritan("YOUR_TOKEN");

print_r($api->getBalance());
print_r($api->getBalanceDeposits());
print_r($api->postBalanceTopup(null, ["amount_ton" => 1]));
print_r($api->getTransactions(["limit" => 20]));
print_r($api->getTransactionsSearchKey(["idempotency_key" => "order-1"]));
print_r($api->getTransactionsTransactionId("TRANSACTION_ID"));
