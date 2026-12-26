import os
import sys

sys.path.insert(0, os.path.join(os.path.dirname(__file__), ".."))
from samaritan import Samaritan

api = Samaritan("YOUR_TOKEN")

print(api.get_prices_single({"product_type": "premium", "months": 3}))
print(api.post_fragment(body={"type": "premium", "username": "username", "months": 3, "idempotency_key": "premium-order-1"}))
