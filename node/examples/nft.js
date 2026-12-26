import { Samaritan } from "../index.js";

const api = new Samaritan("YOUR_TOKEN");

console.log(await api.getNftsSearch({ markets: "mrkt,portals,fragment,getgems", collection: "Loot Bag", sort: "cheapest", limit: 5 }));
console.log(await api.postNftsBuy(undefined, { market: "mrkt", slug: "LootBag-12504", recipient: "username", idempotency_key: "nft-order-1" }));
