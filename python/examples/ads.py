import os
import sys

sys.path.insert(0, os.path.join(os.path.dirname(__file__), ".."))
from samaritan import Samaritan

api = Samaritan("YOUR_TOKEN")

print(api.get_prices_single({"product_type": "ads", "amount": 5}))
print(api.post_fragment(body={"type": "ads", "username": "channelname", "amount_ton": 5, "idempotency_key": "ads-order-1"}))
