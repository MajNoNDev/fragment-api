import { Samaritan } from "../index.js";

const api = new Samaritan("YOUR_TOKEN");

console.log(await api.getPricesSingle({ product_type: "ads", amount: 5 }));
console.log(await api.postFragment(undefined, { type: "ads", username: "channelname", amount_ton: 5, idempotency_key: "ads-order-1" }));
