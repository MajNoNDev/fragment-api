import os
import sys

sys.path.insert(0, os.path.join(os.path.dirname(__file__), ".."))
from samaritan import Samaritan

api = Samaritan("YOUR_TOKEN")

print(api.get_prices())
print(api.get_prices_single({"product_type": "stars", "quantity": 100}))
print(api.get_recipient({"username": "username"}))
print(api.post_fragment(body={"type": "stars", "username": "username", "amount": 100, "idempotency_key": "stars-order-1"}))
