import { Samaritan } from "../index.js";

const api = new Samaritan("YOUR_TOKEN");

console.log(await api.getTgGiftsWalletUsername("username"));
console.log(await api.postTgGiftsWalletActivate(undefined, { username: "username", idempotency_key: "wallet-order-1" }));
