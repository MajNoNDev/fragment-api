import { Samaritan } from "../index.js";

const api = new Samaritan("YOUR_TOKEN");

console.log(await api.postGiveawayCreate(undefined, { type: "stars", channel: "channelname", amount: 100, winners: 3, idempotency_key: "giveaway-order-1" }));
