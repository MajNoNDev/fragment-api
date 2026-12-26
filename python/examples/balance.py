import os
import sys

sys.path.insert(0, os.path.join(os.path.dirname(__file__), ".."))
from samaritan import Samaritan

api = Samaritan("YOUR_TOKEN")

print(api.get_balance())
print(api.get_balance_deposits())
print(api.post_balance_topup(body={"amount_ton": 1}))
print(api.get_transactions({"limit": 20}))
print(api.get_transactions_search_key({"idempotency_key": "order-1"}))
print(api.get_transactions_transaction_id("TRANSACTION_ID"))
