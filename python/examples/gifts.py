import os
import sys

sys.path.insert(0, os.path.join(os.path.dirname(__file__), ".."))
from samaritan import Samaritan

api = Samaritan("YOUR_TOKEN")

print(api.get_tg_gifts_list())
print(api.get_tg_gifts_sticker_gift_id("5170145012310081615"))
print(api.post_tg_gifts_send(body={"gift_id": "5170145012310081615", "username": "username", "idempotency_key": "gift-order-1"}))
print(api.post_tg_gifts_reaction(body={"post_link": "t.me/channelname/123", "count": 10, "idempotency_key": "reaction-order-1"}))
print(api.get_prices_single({"product_type": "gift", "slug": "LootBag-12504"}))
