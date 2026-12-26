import { Samaritan } from "../index.js";

const api = new Samaritan("YOUR_TOKEN");

console.log(await api.getChannelsSearch({ sort: "cheapest", limit: 5 }));
console.log(await api.postChannelsSell(undefined, { channel: "mychannel", price_ton: 10, designy: false, idempotency_key: "channel-sell-1" }));
console.log(await api.getChannelsMy());
console.log(await api.patchChannelsMyListingId("LISTING_ID", undefined, { price_ton: 9, designy: true }));
console.log(await api.postChannelsMyListingIdCheckOwnership("LISTING_ID"));
console.log(await api.postChannelsMyListingIdCancel("LISTING_ID"));
console.log(await api.postChannelsListingIdBuy("LISTING_ID", undefined, { username: "username", idempotency_key: "channel-buy-1" }));
