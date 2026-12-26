import os
import sys

sys.path.insert(0, os.path.join(os.path.dirname(__file__), ".."))
from samaritan import Samaritan

api = Samaritan("YOUR_TOKEN")

print(api.get_nfts_search({"markets": "mrkt,portals,fragment,getgems", "collection": "Loot Bag", "sort": "cheapest", "limit": 5}))
print(api.post_nfts_buy(body={"market": "mrkt", "slug": "LootBag-12504", "recipient": "username", "idempotency_key": "nft-order-1"}))
