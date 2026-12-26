import { Samaritan } from "../index.js";

const api = new Samaritan("YOUR_TOKEN");

console.log(await api.getPrices());
console.log(await api.getPricesSingle({ product_type: "stars", quantity: 100 }));
console.log(await api.getRecipient({ username: "username" }));
console.log(await api.postFragment(undefined, { type: "stars", username: "username", amount: 100, idempotency_key: "stars-order-1" }));
