import os
import sys

sys.path.insert(0, os.path.join(os.path.dirname(__file__), ".."))
from samaritan import Samaritan

api = Samaritan("YOUR_TOKEN")

print(api.get_tg_gifts_wallet_username("username"))
print(api.post_tg_gifts_wallet_activate(body={"username": "username", "idempotency_key": "wallet-order-1"}))
