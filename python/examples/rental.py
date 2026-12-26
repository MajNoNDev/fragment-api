import os
import sys

sys.path.insert(0, os.path.join(os.path.dirname(__file__), ".."))
from samaritan import Samaritan

api = Samaritan("YOUR_TOKEN")

print(api.get_rental_nfts_search({"collection": "Loot Bag", "limit": 5}))
print(api.get_rental_usernames_search({"limit": 5}))
print(api.get_rental_numbers_search({"limit": 5}))
print(api.post_rental_rent(body={"category": "nft", "item_id": "ITEM_ID", "days": 7, "customer_id": "customer-1", "idempotency_key": "rental-order-1"}))
print(api.post_rental_extend(body={"rental_id": "RENTAL_ID", "days": 7, "idempotency_key": "rental-extend-1"}))
print(api.get_rental_my())
print(api.get_rental_rental_id("RENTAL_ID"))
print(api.post_rental_connect(body={"rental_id": "RENTAL_ID", "customer_id": "customer-1"}))
print(api.get_rental_connect_status({"rental_id": "RENTAL_ID"}))
print(api.post_rental_disconnect(body={"rental_id": "RENTAL_ID"}))
print(api.post_rental_rental_id_display("RENTAL_ID", body={"customer_id": "customer-1"}))
print(api.post_rental_rental_id_login_code("RENTAL_ID"))
print(api.post_rental_rental_id_login_code_toggle("RENTAL_ID", body={"enabled": True}))
print(api.post_rental_rental_id_tonconnect("RENTAL_ID"))
