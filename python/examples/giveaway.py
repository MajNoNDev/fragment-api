import os
import sys

sys.path.insert(0, os.path.join(os.path.dirname(__file__), ".."))
from samaritan import Samaritan

api = Samaritan("YOUR_TOKEN")

print(api.post_giveaway_create(body={"type": "stars", "channel": "channelname", "amount": 100, "winners": 3, "idempotency_key": "giveaway-order-1"}))
