import { Samaritan } from "../index.js";

const api = new Samaritan("YOUR_TOKEN");

console.log(await api.getUsernamesSearch({ markets: "fragment,getgems", username: "cool", sort: "cheapest", limit: 5 }));
console.log(await api.getPricesSingle({ product_type: "username", username: "coolusername" }));
console.log(await api.postUsernamesBuy(undefined, { market: "fragment", username: "coolusername", recipient: "username", idempotency_key: "username-order-1" }));
