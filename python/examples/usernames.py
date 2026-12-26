import os
import sys

sys.path.insert(0, os.path.join(os.path.dirname(__file__), ".."))
from samaritan import Samaritan

api = Samaritan("YOUR_TOKEN")

print(api.get_usernames_search({"markets": "fragment,getgems", "username": "cool", "sort": "cheapest", "limit": 5}))
print(api.get_prices_single({"product_type": "username", "username": "coolusername"}))
print(api.post_usernames_buy(body={"market": "fragment", "username": "coolusername", "recipient": "username", "idempotency_key": "username-order-1"}))
