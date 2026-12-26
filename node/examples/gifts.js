import { Samaritan } from "../index.js";

const api = new Samaritan("YOUR_TOKEN");

console.log(await api.getTgGiftsList());
console.log(await api.getTgGiftsStickerGiftId("5170145012310081615"));
console.log(await api.postTgGiftsSend(undefined, { gift_id: "5170145012310081615", username: "username", idempotency_key: "gift-order-1" }));
console.log(await api.postTgGiftsReaction(undefined, { post_link: "t.me/channelname/123", count: 10, idempotency_key: "reaction-order-1" }));
console.log(await api.getPricesSingle({ product_type: "gift", slug: "LootBag-12504" }));
