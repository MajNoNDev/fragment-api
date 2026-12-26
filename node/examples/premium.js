import { Samaritan } from "../index.js";

const api = new Samaritan("YOUR_TOKEN");

console.log(await api.getPricesSingle({ product_type: "premium", months: 3 }));
console.log(await api.postFragment(undefined, { type: "premium", username: "username", months: 3, idempotency_key: "premium-order-1" }));
