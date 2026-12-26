import os
import sys

sys.path.insert(0, os.path.join(os.path.dirname(__file__), ".."))
from samaritan import Samaritan

api = Samaritan("YOUR_TOKEN")

print(api.get_channels_search({"sort": "cheapest", "limit": 5}))
print(api.post_channels_sell(body={"channel": "mychannel", "price_ton": 10, "designy": False, "idempotency_key": "channel-sell-1"}))
print(api.get_channels_my())
print(api.patch_channels_my_listing_id("LISTING_ID", body={"price_ton": 9, "designy": True}))
print(api.post_channels_my_listing_id_check_ownership("LISTING_ID"))
print(api.post_channels_my_listing_id_cancel("LISTING_ID"))
print(api.post_channels_listing_id_buy("LISTING_ID", body={"username": "username", "idempotency_key": "channel-buy-1"}))
