import os
import sys

sys.path.insert(0, os.path.join(os.path.dirname(__file__), ".."))
from samaritan import Samaritan

api = Samaritan("YOUR_TOKEN")

print(api.get_callbacks())
print(api.post_callbacks(body={"url": "https://example.com/webhook"}))
print(api.delete_callbacks_callback_id("CALLBACK_ID"))
