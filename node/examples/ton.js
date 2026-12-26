import { Samaritan } from "../index.js";

const api = new Samaritan("YOUR_TOKEN");

console.log(await api.postTonSend(undefined, { recipient: "username", amount_ton: 0.1, idempotency_key: "ton-order-1" }));
