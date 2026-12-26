import os
import sys

sys.path.insert(0, os.path.join(os.path.dirname(__file__), ".."))
from samaritan import Samaritan

api = Samaritan("YOUR_TOKEN")

print(api.get_numbers_search({"markets": "fragment,getgems", "sort": "cheapest", "limit": 5}))
print(api.get_prices_single({"product_type": "number", "number": "+88809476125"}))
print(api.post_numbers_buy(body={"market": "fragment", "number": "+88809476125", "idempotency_key": "number-order-1"}))
print(api.post_numbers_request_code(body={"code_request_id": "CODE_REQUEST_ID"}))
