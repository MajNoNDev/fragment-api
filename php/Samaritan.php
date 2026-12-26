<?php
class SamaritanError extends Exception {
    public $status;
    public $body;
    public function __construct($status, $body) { parent::__construct(json_encode($body)); $this->status = $status; $this->body = $body; }
}
class Samaritan {
    private $apiKey;
    private $baseUrl;
    public function __construct($apiKey, $baseUrl = "https://api.dev-o.ir") { $this->apiKey = $apiKey; $this->baseUrl = rtrim($baseUrl, "/"); }
    public function request($method, $path, $params = null, $body = null) {
        $url = $this->baseUrl . $path;
        if ($params) { $clean = array_filter($params, function ($v) { return $v !== null; }); if ($clean) $url .= "?" . http_build_query($clean); }
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_CUSTOMREQUEST => $method, CURLOPT_TIMEOUT => 300, CURLOPT_HTTPHEADER => ["X-API-Key: " . $this->apiKey, "Content-Type: application/json"]]);
        if ($body !== null) curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        $raw = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        $data = $raw ? json_decode($raw, true) : [];
        if ($status < 200 || $status >= 300) throw new SamaritanError($status, $data);
        return $data;
    }
    public function getBalance($params = null, $body = null) { return $this->request("GET", "/api/v1/balance", $params, $body); }
    public function getBalanceDeposits($params = null, $body = null) { return $this->request("GET", "/api/v1/balance/deposits", $params, $body); }
    public function postBalanceTopup($params = null, $body = null) { return $this->request("POST", "/api/v1/balance/topup", $params, $body); }
    public function getCallbacks($params = null, $body = null) { return $this->request("GET", "/api/v1/callbacks", $params, $body); }
    public function postCallbacks($params = null, $body = null) { return $this->request("POST", "/api/v1/callbacks", $params, $body); }
    public function deleteCallbacksCallbackId($callbackId, $params = null, $body = null) { return $this->request("DELETE", "/api/v1/callbacks/" . rawurlencode($callbackId) . "", $params, $body); }
    public function postCashoutOrders($params = null, $body = null) { return $this->request("POST", "/api/v1/cashout/orders", $params, $body); }
    public function getCashoutOrders($params = null, $body = null) { return $this->request("GET", "/api/v1/cashout/orders", $params, $body); }
    public function getCashoutOrdersOrderId($orderId, $params = null, $body = null) { return $this->request("GET", "/api/v1/cashout/orders/" . rawurlencode($orderId) . "", $params, $body); }
    public function postCashoutOrdersOrderIdCancel($orderId, $params = null, $body = null) { return $this->request("POST", "/api/v1/cashout/orders/" . rawurlencode($orderId) . "/cancel", $params, $body); }
    public function postCashoutOrdersOrderIdCheckOwnership($orderId, $params = null, $body = null) { return $this->request("POST", "/api/v1/cashout/orders/" . rawurlencode($orderId) . "/check-ownership", $params, $body); }
    public function getChannelsMy($params = null, $body = null) { return $this->request("GET", "/api/v1/channels/my", $params, $body); }
    public function patchChannelsMyListingId($listingId, $params = null, $body = null) { return $this->request("PATCH", "/api/v1/channels/my/" . rawurlencode($listingId) . "", $params, $body); }
    public function postChannelsMyListingIdCancel($listingId, $params = null, $body = null) { return $this->request("POST", "/api/v1/channels/my/" . rawurlencode($listingId) . "/cancel", $params, $body); }
    public function postChannelsMyListingIdCheckOwnership($listingId, $params = null, $body = null) { return $this->request("POST", "/api/v1/channels/my/" . rawurlencode($listingId) . "/check-ownership", $params, $body); }
    public function getChannelsSearch($params = null, $body = null) { return $this->request("GET", "/api/v1/channels/search", $params, $body); }
    public function postChannelsSell($params = null, $body = null) { return $this->request("POST", "/api/v1/channels/sell", $params, $body); }
    public function postChannelsListingIdBuy($listingId, $params = null, $body = null) { return $this->request("POST", "/api/v1/channels/" . rawurlencode($listingId) . "/buy", $params, $body); }
    public function postFragment($params = null, $body = null) { return $this->request("POST", "/api/v1/fragment", $params, $body); }
    public function postGiveawayCreate($params = null, $body = null) { return $this->request("POST", "/api/v1/giveaway/create", $params, $body); }
    public function postNftsBuy($params = null, $body = null) { return $this->request("POST", "/api/v1/nfts/buy", $params, $body); }
    public function getNftsSearch($params = null, $body = null) { return $this->request("GET", "/api/v1/nfts/search", $params, $body); }
    public function postNumbersBuy($params = null, $body = null) { return $this->request("POST", "/api/v1/numbers/buy", $params, $body); }
    public function postNumbersRequestCode($params = null, $body = null) { return $this->request("POST", "/api/v1/numbers/request-code", $params, $body); }
    public function getNumbersSearch($params = null, $body = null) { return $this->request("GET", "/api/v1/numbers/search", $params, $body); }
    public function getPrices($params = null, $body = null) { return $this->request("GET", "/api/v1/prices", $params, $body); }
    public function getPricesSingle($params = null, $body = null) { return $this->request("GET", "/api/v1/prices/single", $params, $body); }
    public function getRecipient($params = null, $body = null) { return $this->request("GET", "/api/v1/recipient", $params, $body); }
    public function postRentalConnect($params = null, $body = null) { return $this->request("POST", "/api/v1/rental/connect", $params, $body); }
    public function getRentalConnectStatus($params = null, $body = null) { return $this->request("GET", "/api/v1/rental/connect/status", $params, $body); }
    public function postRentalDisconnect($params = null, $body = null) { return $this->request("POST", "/api/v1/rental/disconnect", $params, $body); }
    public function postRentalExtend($params = null, $body = null) { return $this->request("POST", "/api/v1/rental/extend", $params, $body); }
    public function getRentalMy($params = null, $body = null) { return $this->request("GET", "/api/v1/rental/my", $params, $body); }
    public function getRentalNftsSearch($params = null, $body = null) { return $this->request("GET", "/api/v1/rental/nfts/search", $params, $body); }
    public function getRentalNumbersSearch($params = null, $body = null) { return $this->request("GET", "/api/v1/rental/numbers/search", $params, $body); }
    public function postRentalRent($params = null, $body = null) { return $this->request("POST", "/api/v1/rental/rent", $params, $body); }
    public function getRentalUsernamesSearch($params = null, $body = null) { return $this->request("GET", "/api/v1/rental/usernames/search", $params, $body); }
    public function getRentalRentalId($rentalId, $params = null, $body = null) { return $this->request("GET", "/api/v1/rental/" . rawurlencode($rentalId) . "", $params, $body); }
    public function postRentalRentalIdDisplay($rentalId, $params = null, $body = null) { return $this->request("POST", "/api/v1/rental/" . rawurlencode($rentalId) . "/display", $params, $body); }
    public function postRentalRentalIdLoginCode($rentalId, $params = null, $body = null) { return $this->request("POST", "/api/v1/rental/" . rawurlencode($rentalId) . "/login-code", $params, $body); }
    public function postRentalRentalIdLoginCodeToggle($rentalId, $params = null, $body = null) { return $this->request("POST", "/api/v1/rental/" . rawurlencode($rentalId) . "/login-code/toggle", $params, $body); }
    public function postRentalRentalIdTonconnect($rentalId, $params = null, $body = null) { return $this->request("POST", "/api/v1/rental/" . rawurlencode($rentalId) . "/tonconnect", $params, $body); }
    public function getTgGiftsList($params = null, $body = null) { return $this->request("GET", "/api/v1/tg-gifts/list", $params, $body); }
    public function postTgGiftsReaction($params = null, $body = null) { return $this->request("POST", "/api/v1/tg-gifts/reaction", $params, $body); }
    public function postTgGiftsSend($params = null, $body = null) { return $this->request("POST", "/api/v1/tg-gifts/send", $params, $body); }
    public function getTgGiftsStickerGiftId($giftId, $params = null, $body = null) { return $this->request("GET", "/api/v1/tg-gifts/sticker/" . rawurlencode($giftId) . "", $params, $body); }
    public function postTgGiftsWalletActivate($params = null, $body = null) { return $this->request("POST", "/api/v1/tg-gifts/wallet/activate", $params, $body); }
    public function getTgGiftsWalletUsername($username, $params = null, $body = null) { return $this->request("GET", "/api/v1/tg-gifts/wallet/" . rawurlencode($username) . "", $params, $body); }
    public function postTonSend($params = null, $body = null) { return $this->request("POST", "/api/v1/ton/send", $params, $body); }
    public function getTransactions($params = null, $body = null) { return $this->request("GET", "/api/v1/transactions", $params, $body); }
    public function getTransactionsSearchKey($params = null, $body = null) { return $this->request("GET", "/api/v1/transactions/search/key", $params, $body); }
    public function getTransactionsTransactionId($transactionId, $params = null, $body = null) { return $this->request("GET", "/api/v1/transactions/" . rawurlencode($transactionId) . "", $params, $body); }
    public function postUsernamesBuy($params = null, $body = null) { return $this->request("POST", "/api/v1/usernames/buy", $params, $body); }
    public function getUsernamesSearch($params = null, $body = null) { return $this->request("GET", "/api/v1/usernames/search", $params, $body); }
}
