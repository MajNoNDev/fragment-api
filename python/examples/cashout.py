import os
import sys

sys.path.insert(0, os.path.join(os.path.dirname(__file__), ".."))
from samaritan import Samaritan

api = Samaritan("YOUR_TOKEN")

print(api.post_cashout_orders(body={"channel": "mychannel", "idempotency_key": "cashout-order-1"}))
print(api.get_cashout_orders())
print(api.get_cashout_orders_order_id("ORDER_ID"))
print(api.post_cashout_orders_order_id_check_ownership("ORDER_ID"))
print(api.post_cashout_orders_order_id_cancel("ORDER_ID"))
