import os
import sys

sys.path.insert(0, os.path.join(os.path.dirname(__file__), ".."))
from samaritan import Samaritan

api = Samaritan("YOUR_TOKEN")

print(api.post_ton_send(body={"recipient": "username", "amount_ton": 0.1, "idempotency_key": "ton-order-1"}))
