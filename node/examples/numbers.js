import { Samaritan } from "../index.js";

const api = new Samaritan("YOUR_TOKEN");

console.log(await api.getNumbersSearch({ markets: "fragment,getgems", sort: "cheapest", limit: 5 }));
console.log(await api.getPricesSingle({ product_type: "number", number: "+88809476125" }));
console.log(await api.postNumbersBuy(undefined, { market: "fragment", number: "+88809476125", idempotency_key: "number-order-1" }));
console.log(await api.postNumbersRequestCode(undefined, { code_request_id: "CODE_REQUEST_ID" }));
