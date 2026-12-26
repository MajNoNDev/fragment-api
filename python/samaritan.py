import json
import urllib.parse
import urllib.request

class SamaritanError(Exception):
    def __init__(self, status, body):
        super().__init__(str(body))
        self.status = status
        self.body = body

class Samaritan:
    def __init__(self, api_key, base_url="https://api.dev-o.ir"):
        self.api_key = api_key
        self.base_url = base_url.rstrip("/")

    def request(self, method, path, params=None, body=None):
        url = self.base_url + path
        if params:
            clean = {k: v for k, v in params.items() if v is not None}
            if clean:
                url += "?" + urllib.parse.urlencode(clean)
        data = json.dumps(body).encode() if body is not None else None
        req = urllib.request.Request(url, data=data, method=method, headers={"X-API-Key": self.api_key, "Content-Type": "application/json"})
        try:
            with urllib.request.urlopen(req, timeout=300) as res:
                raw = res.read()
                return json.loads(raw) if raw else {}
        except urllib.error.HTTPError as e:
            raw = e.read()
            try:
                parsed = json.loads(raw)
            except Exception:
                parsed = {"error": raw.decode(errors="replace")}
            raise SamaritanError(e.code, parsed)

    def get_balance(self, params=None, body=None):
        return self.request("GET", "/api/v1/balance", params, body)

    def get_balance_deposits(self, params=None, body=None):
        return self.request("GET", "/api/v1/balance/deposits", params, body)

    def post_balance_topup(self, params=None, body=None):
        return self.request("POST", "/api/v1/balance/topup", params, body)

    def get_callbacks(self, params=None, body=None):
        return self.request("GET", "/api/v1/callbacks", params, body)

    def post_callbacks(self, params=None, body=None):
        return self.request("POST", "/api/v1/callbacks", params, body)

    def delete_callbacks_callback_id(self, callback_id, params=None, body=None):
        return self.request("DELETE", "/api/v1/callbacks/"+urllib.parse.quote(str(callback_id), safe="")+"", params, body)

    def post_cashout_orders(self, params=None, body=None):
        return self.request("POST", "/api/v1/cashout/orders", params, body)

    def get_cashout_orders(self, params=None, body=None):
        return self.request("GET", "/api/v1/cashout/orders", params, body)

    def get_cashout_orders_order_id(self, order_id, params=None, body=None):
        return self.request("GET", "/api/v1/cashout/orders/"+urllib.parse.quote(str(order_id), safe="")+"", params, body)

    def post_cashout_orders_order_id_cancel(self, order_id, params=None, body=None):
        return self.request("POST", "/api/v1/cashout/orders/"+urllib.parse.quote(str(order_id), safe="")+"/cancel", params, body)

    def post_cashout_orders_order_id_check_ownership(self, order_id, params=None, body=None):
        return self.request("POST", "/api/v1/cashout/orders/"+urllib.parse.quote(str(order_id), safe="")+"/check-ownership", params, body)

    def get_channels_my(self, params=None, body=None):
        return self.request("GET", "/api/v1/channels/my", params, body)

    def patch_channels_my_listing_id(self, listing_id, params=None, body=None):
        return self.request("PATCH", "/api/v1/channels/my/"+urllib.parse.quote(str(listing_id), safe="")+"", params, body)

    def post_channels_my_listing_id_cancel(self, listing_id, params=None, body=None):
        return self.request("POST", "/api/v1/channels/my/"+urllib.parse.quote(str(listing_id), safe="")+"/cancel", params, body)

    def post_channels_my_listing_id_check_ownership(self, listing_id, params=None, body=None):
        return self.request("POST", "/api/v1/channels/my/"+urllib.parse.quote(str(listing_id), safe="")+"/check-ownership", params, body)

    def get_channels_search(self, params=None, body=None):
        return self.request("GET", "/api/v1/channels/search", params, body)

    def post_channels_sell(self, params=None, body=None):
        return self.request("POST", "/api/v1/channels/sell", params, body)

    def post_channels_listing_id_buy(self, listing_id, params=None, body=None):
        return self.request("POST", "/api/v1/channels/"+urllib.parse.quote(str(listing_id), safe="")+"/buy", params, body)

    def post_fragment(self, params=None, body=None):
        return self.request("POST", "/api/v1/fragment", params, body)

    def post_giveaway_create(self, params=None, body=None):
        return self.request("POST", "/api/v1/giveaway/create", params, body)

    def post_nfts_buy(self, params=None, body=None):
        return self.request("POST", "/api/v1/nfts/buy", params, body)

    def get_nfts_search(self, params=None, body=None):
        return self.request("GET", "/api/v1/nfts/search", params, body)

    def post_numbers_buy(self, params=None, body=None):
        return self.request("POST", "/api/v1/numbers/buy", params, body)

    def post_numbers_request_code(self, params=None, body=None):
        return self.request("POST", "/api/v1/numbers/request-code", params, body)

    def get_numbers_search(self, params=None, body=None):
        return self.request("GET", "/api/v1/numbers/search", params, body)

    def get_prices(self, params=None, body=None):
        return self.request("GET", "/api/v1/prices", params, body)

    def get_prices_single(self, params=None, body=None):
        return self.request("GET", "/api/v1/prices/single", params, body)

    def get_recipient(self, params=None, body=None):
        return self.request("GET", "/api/v1/recipient", params, body)

    def post_rental_connect(self, params=None, body=None):
        return self.request("POST", "/api/v1/rental/connect", params, body)

    def get_rental_connect_status(self, params=None, body=None):
        return self.request("GET", "/api/v1/rental/connect/status", params, body)

    def post_rental_disconnect(self, params=None, body=None):
        return self.request("POST", "/api/v1/rental/disconnect", params, body)

    def post_rental_extend(self, params=None, body=None):
        return self.request("POST", "/api/v1/rental/extend", params, body)

    def get_rental_my(self, params=None, body=None):
        return self.request("GET", "/api/v1/rental/my", params, body)

    def get_rental_nfts_search(self, params=None, body=None):
        return self.request("GET", "/api/v1/rental/nfts/search", params, body)

    def get_rental_numbers_search(self, params=None, body=None):
        return self.request("GET", "/api/v1/rental/numbers/search", params, body)

    def post_rental_rent(self, params=None, body=None):
        return self.request("POST", "/api/v1/rental/rent", params, body)

    def get_rental_usernames_search(self, params=None, body=None):
        return self.request("GET", "/api/v1/rental/usernames/search", params, body)

    def get_rental_rental_id(self, rental_id, params=None, body=None):
        return self.request("GET", "/api/v1/rental/"+urllib.parse.quote(str(rental_id), safe="")+"", params, body)

    def post_rental_rental_id_display(self, rental_id, params=None, body=None):
        return self.request("POST", "/api/v1/rental/"+urllib.parse.quote(str(rental_id), safe="")+"/display", params, body)

    def post_rental_rental_id_login_code(self, rental_id, params=None, body=None):
        return self.request("POST", "/api/v1/rental/"+urllib.parse.quote(str(rental_id), safe="")+"/login-code", params, body)

    def post_rental_rental_id_login_code_toggle(self, rental_id, params=None, body=None):
        return self.request("POST", "/api/v1/rental/"+urllib.parse.quote(str(rental_id), safe="")+"/login-code/toggle", params, body)

    def post_rental_rental_id_tonconnect(self, rental_id, params=None, body=None):
        return self.request("POST", "/api/v1/rental/"+urllib.parse.quote(str(rental_id), safe="")+"/tonconnect", params, body)

    def get_tg_gifts_list(self, params=None, body=None):
        return self.request("GET", "/api/v1/tg-gifts/list", params, body)

    def post_tg_gifts_reaction(self, params=None, body=None):
        return self.request("POST", "/api/v1/tg-gifts/reaction", params, body)

    def post_tg_gifts_send(self, params=None, body=None):
        return self.request("POST", "/api/v1/tg-gifts/send", params, body)

    def get_tg_gifts_sticker_gift_id(self, gift_id, params=None, body=None):
        return self.request("GET", "/api/v1/tg-gifts/sticker/"+urllib.parse.quote(str(gift_id), safe="")+"", params, body)

    def post_tg_gifts_wallet_activate(self, params=None, body=None):
        return self.request("POST", "/api/v1/tg-gifts/wallet/activate", params, body)

    def get_tg_gifts_wallet_username(self, username, params=None, body=None):
        return self.request("GET", "/api/v1/tg-gifts/wallet/"+urllib.parse.quote(str(username), safe="")+"", params, body)

    def post_ton_send(self, params=None, body=None):
        return self.request("POST", "/api/v1/ton/send", params, body)

    def get_transactions(self, params=None, body=None):
        return self.request("GET", "/api/v1/transactions", params, body)

    def get_transactions_search_key(self, params=None, body=None):
        return self.request("GET", "/api/v1/transactions/search/key", params, body)

    def get_transactions_transaction_id(self, transaction_id, params=None, body=None):
        return self.request("GET", "/api/v1/transactions/"+urllib.parse.quote(str(transaction_id), safe="")+"", params, body)

    def post_usernames_buy(self, params=None, body=None):
        return self.request("POST", "/api/v1/usernames/buy", params, body)

    def get_usernames_search(self, params=None, body=None):
        return self.request("GET", "/api/v1/usernames/search", params, body)
