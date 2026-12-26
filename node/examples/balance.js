import { Samaritan } from "../index.js";

const api = new Samaritan("YOUR_TOKEN");

console.log(await api.getBalance());
console.log(await api.getBalanceDeposits());
console.log(await api.postBalanceTopup(undefined, { amount_ton: 1 }));
console.log(await api.getTransactions({ limit: 20 }));
console.log(await api.getTransactionsSearchKey({ idempotency_key: "order-1" }));
console.log(await api.getTransactionsTransactionId("TRANSACTION_ID"));
