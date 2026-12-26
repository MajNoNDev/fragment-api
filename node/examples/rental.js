import { Samaritan } from "../index.js";

const api = new Samaritan("YOUR_TOKEN");

console.log(await api.getRentalNftsSearch({ collection: "Loot Bag", limit: 5 }));
console.log(await api.getRentalUsernamesSearch({ limit: 5 }));
console.log(await api.getRentalNumbersSearch({ limit: 5 }));
console.log(await api.postRentalRent(undefined, { category: "nft", item_id: "ITEM_ID", days: 7, customer_id: "customer-1", idempotency_key: "rental-order-1" }));
console.log(await api.postRentalExtend(undefined, { rental_id: "RENTAL_ID", days: 7, idempotency_key: "rental-extend-1" }));
console.log(await api.getRentalMy());
console.log(await api.getRentalRentalId("RENTAL_ID"));
console.log(await api.postRentalConnect(undefined, { rental_id: "RENTAL_ID", customer_id: "customer-1" }));
console.log(await api.getRentalConnectStatus({ rental_id: "RENTAL_ID" }));
console.log(await api.postRentalDisconnect(undefined, { rental_id: "RENTAL_ID" }));
console.log(await api.postRentalRentalIdDisplay("RENTAL_ID", undefined, { customer_id: "customer-1" }));
console.log(await api.postRentalRentalIdLoginCode("RENTAL_ID"));
console.log(await api.postRentalRentalIdLoginCodeToggle("RENTAL_ID", undefined, { enabled: true }));
console.log(await api.postRentalRentalIdTonconnect("RENTAL_ID"));
