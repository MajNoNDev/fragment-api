import { Samaritan } from "../index.js";

const api = new Samaritan("YOUR_TOKEN");

console.log(await api.postCashoutOrders(undefined, { channel: "mychannel", idempotency_key: "cashout-order-1" }));
console.log(await api.getCashoutOrders());
console.log(await api.getCashoutOrdersOrderId("ORDER_ID"));
console.log(await api.postCashoutOrdersOrderIdCheckOwnership("ORDER_ID"));
console.log(await api.postCashoutOrdersOrderIdCancel("ORDER_ID"));
