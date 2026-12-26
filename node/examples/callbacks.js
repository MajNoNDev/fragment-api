import { Samaritan } from "../index.js";

const api = new Samaritan("YOUR_TOKEN");

console.log(await api.getCallbacks());
console.log(await api.postCallbacks(undefined, { url: "https://example.com/webhook" }));
console.log(await api.deleteCallbacksCallbackId("CALLBACK_ID"));
