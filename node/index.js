export class SamaritanError extends Error {
  constructor(status, body) { super(JSON.stringify(body)); this.status = status; this.body = body; }
}
export class Samaritan {
  constructor(apiKey, baseUrl = "https://api.dev-o.ir") { this.apiKey = apiKey; this.baseUrl = baseUrl.replace(/\/$/, ""); }
  async request(method, path, params, body) {
    const url = new URL(this.baseUrl + path);
    if (params) for (const [k, v] of Object.entries(params)) if (v !== undefined && v !== null) url.searchParams.set(k, v);
    const res = await fetch(url, { method, headers: { "X-API-Key": this.apiKey, "Content-Type": "application/json" }, body: body === undefined ? undefined : JSON.stringify(body) });
    const text = await res.text();
    const data = text ? JSON.parse(text) : {};
    if (!res.ok) throw new SamaritanError(res.status, data);
    return data;
  }
  getBalance(params, body) { return this.request("GET", `/api/v1/balance`, params, body); }
  getBalanceDeposits(params, body) { return this.request("GET", `/api/v1/balance/deposits`, params, body); }
  postBalanceTopup(params, body) { return this.request("POST", `/api/v1/balance/topup`, params, body); }
  getCallbacks(params, body) { return this.request("GET", `/api/v1/callbacks`, params, body); }
  postCallbacks(params, body) { return this.request("POST", `/api/v1/callbacks`, params, body); }
  deleteCallbacksCallbackId(callbackId, params, body) { return this.request("DELETE", `/api/v1/callbacks/${encodeURIComponent(callbackId)}`, params, body); }
  postCashoutOrders(params, body) { return this.request("POST", `/api/v1/cashout/orders`, params, body); }
  getCashoutOrders(params, body) { return this.request("GET", `/api/v1/cashout/orders`, params, body); }
  getCashoutOrdersOrderId(orderId, params, body) { return this.request("GET", `/api/v1/cashout/orders/${encodeURIComponent(orderId)}`, params, body); }
  postCashoutOrdersOrderIdCancel(orderId, params, body) { return this.request("POST", `/api/v1/cashout/orders/${encodeURIComponent(orderId)}/cancel`, params, body); }
  postCashoutOrdersOrderIdCheckOwnership(orderId, params, body) { return this.request("POST", `/api/v1/cashout/orders/${encodeURIComponent(orderId)}/check-ownership`, params, body); }
  getChannelsMy(params, body) { return this.request("GET", `/api/v1/channels/my`, params, body); }
  patchChannelsMyListingId(listingId, params, body) { return this.request("PATCH", `/api/v1/channels/my/${encodeURIComponent(listingId)}`, params, body); }
  postChannelsMyListingIdCancel(listingId, params, body) { return this.request("POST", `/api/v1/channels/my/${encodeURIComponent(listingId)}/cancel`, params, body); }
  postChannelsMyListingIdCheckOwnership(listingId, params, body) { return this.request("POST", `/api/v1/channels/my/${encodeURIComponent(listingId)}/check-ownership`, params, body); }
  getChannelsSearch(params, body) { return this.request("GET", `/api/v1/channels/search`, params, body); }
  postChannelsSell(params, body) { return this.request("POST", `/api/v1/channels/sell`, params, body); }
  postChannelsListingIdBuy(listingId, params, body) { return this.request("POST", `/api/v1/channels/${encodeURIComponent(listingId)}/buy`, params, body); }
  postFragment(params, body) { return this.request("POST", `/api/v1/fragment`, params, body); }
  postGiveawayCreate(params, body) { return this.request("POST", `/api/v1/giveaway/create`, params, body); }
  postNftsBuy(params, body) { return this.request("POST", `/api/v1/nfts/buy`, params, body); }
  getNftsSearch(params, body) { return this.request("GET", `/api/v1/nfts/search`, params, body); }
  postNumbersBuy(params, body) { return this.request("POST", `/api/v1/numbers/buy`, params, body); }
  postNumbersRequestCode(params, body) { return this.request("POST", `/api/v1/numbers/request-code`, params, body); }
  getNumbersSearch(params, body) { return this.request("GET", `/api/v1/numbers/search`, params, body); }
  getPrices(params, body) { return this.request("GET", `/api/v1/prices`, params, body); }
  getPricesSingle(params, body) { return this.request("GET", `/api/v1/prices/single`, params, body); }
  getRecipient(params, body) { return this.request("GET", `/api/v1/recipient`, params, body); }
  postRentalConnect(params, body) { return this.request("POST", `/api/v1/rental/connect`, params, body); }
  getRentalConnectStatus(params, body) { return this.request("GET", `/api/v1/rental/connect/status`, params, body); }
  postRentalDisconnect(params, body) { return this.request("POST", `/api/v1/rental/disconnect`, params, body); }
  postRentalExtend(params, body) { return this.request("POST", `/api/v1/rental/extend`, params, body); }
  getRentalMy(params, body) { return this.request("GET", `/api/v1/rental/my`, params, body); }
  getRentalNftsSearch(params, body) { return this.request("GET", `/api/v1/rental/nfts/search`, params, body); }
  getRentalNumbersSearch(params, body) { return this.request("GET", `/api/v1/rental/numbers/search`, params, body); }
  postRentalRent(params, body) { return this.request("POST", `/api/v1/rental/rent`, params, body); }
  getRentalUsernamesSearch(params, body) { return this.request("GET", `/api/v1/rental/usernames/search`, params, body); }
  getRentalRentalId(rentalId, params, body) { return this.request("GET", `/api/v1/rental/${encodeURIComponent(rentalId)}`, params, body); }
  postRentalRentalIdDisplay(rentalId, params, body) { return this.request("POST", `/api/v1/rental/${encodeURIComponent(rentalId)}/display`, params, body); }
  postRentalRentalIdLoginCode(rentalId, params, body) { return this.request("POST", `/api/v1/rental/${encodeURIComponent(rentalId)}/login-code`, params, body); }
  postRentalRentalIdLoginCodeToggle(rentalId, params, body) { return this.request("POST", `/api/v1/rental/${encodeURIComponent(rentalId)}/login-code/toggle`, params, body); }
  postRentalRentalIdTonconnect(rentalId, params, body) { return this.request("POST", `/api/v1/rental/${encodeURIComponent(rentalId)}/tonconnect`, params, body); }
  getTgGiftsList(params, body) { return this.request("GET", `/api/v1/tg-gifts/list`, params, body); }
  postTgGiftsReaction(params, body) { return this.request("POST", `/api/v1/tg-gifts/reaction`, params, body); }
  postTgGiftsSend(params, body) { return this.request("POST", `/api/v1/tg-gifts/send`, params, body); }
  getTgGiftsStickerGiftId(giftId, params, body) { return this.request("GET", `/api/v1/tg-gifts/sticker/${encodeURIComponent(giftId)}`, params, body); }
  postTgGiftsWalletActivate(params, body) { return this.request("POST", `/api/v1/tg-gifts/wallet/activate`, params, body); }
  getTgGiftsWalletUsername(username, params, body) { return this.request("GET", `/api/v1/tg-gifts/wallet/${encodeURIComponent(username)}`, params, body); }
  postTonSend(params, body) { return this.request("POST", `/api/v1/ton/send`, params, body); }
  getTransactions(params, body) { return this.request("GET", `/api/v1/transactions`, params, body); }
  getTransactionsSearchKey(params, body) { return this.request("GET", `/api/v1/transactions/search/key`, params, body); }
  getTransactionsTransactionId(transactionId, params, body) { return this.request("GET", `/api/v1/transactions/${encodeURIComponent(transactionId)}`, params, body); }
  postUsernamesBuy(params, body) { return this.request("POST", `/api/v1/usernames/buy`, params, body); }
  getUsernamesSearch(params, body) { return this.request("GET", `/api/v1/usernames/search`, params, body); }
}
