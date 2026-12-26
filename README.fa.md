# Fragment API — API استارز، پریمیوم، گیفت و NFT تلگرام

[English](README.md) | فارسی | [Русский](README.ru.md)

کتابخانه‌های خودکار Fragment API در Python، Node.js و PHP برای خرید استارز تلگرام، پریمیوم تلگرام، گیفت‌های کلکسیونی، NFT، یوزرنیم و شماره +888، ارسال TON، رنتال گیفت و خرید و فروش کانال — با قدرت Samaritan API.

کلمات کلیدی: fragment api, telegram api, telegram stars api, telegram premium api, telegram gifts api, nft api, ton api, fragment.com, portals, mrkt, getgems.

آدرس پایه: `https://api.dev-o.ir`

توکن را از [@SamaritanApiBot](https://t.me/SamaritanApiBot) بگیرید.

## Python

```python
from samaritan import Samaritan
api = Samaritan("YOUR_TOKEN")
print(api.get_balance())
print(api.get_nfts_search({"collection": "Loot Bag", "limit": 5}))
print(api.post_nfts_buy(body={"market": "mrkt", "slug": "LootBag-12504", "recipient": "username"}))
```

## Node.js

```js
import { Samaritan } from "./node/index.js";
const api = new Samaritan("YOUR_TOKEN");
console.log(await api.getBalance());
console.log(await api.getNftsSearch({ collection: "Loot Bag", limit: 5 }));
```

## PHP

```php
<?php
require "php/Samaritan.php";
$api = new Samaritan("YOUR_TOKEN");
print_r($api->getBalance());
print_r($api->getNftsSearch(["collection" => "Loot Bag", "limit" => 5]));
```

هر اندپوینت یک متد با نام مشخص دارد. پارامترهای کوئری در `params` و بدنه JSON در `body` قرار می‌گیرند.

مستندات کامل: https://api.dev-o.ir/docs

## مثال‌ها

مثال آماده برای همه اندپوینت‌ها، دسته‌بندی‌شده بر اساس محصول، در `python/examples/` و `node/examples/` و `php/examples/`: `balance`، `stars`، `premium`، `ads`، `gifts`، `nft`، `usernames`، `numbers`، `ton`، `wallet`، `giveaway`، `rental`، `channels`، `cashout`، `callbacks`. توکن خودت را جای `YOUR_TOKEN` بگذار و فایل را اجرا کن، مثلاً `python3 python/examples/stars.py`.
