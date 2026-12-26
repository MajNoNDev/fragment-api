# Fragment API — Telegram Stars, Premium, Gifts & NFT API

English | [فارسی](README.fa.md) | [Русский](README.ru.md)

Automatic Fragment API clients in Python, Node.js and PHP for buying Telegram Stars, Telegram Premium, collectible gifts, NFTs, usernames and +888 numbers, sending TON, renting gifts and selling channels — powered by the Samaritan API.

Keywords: fragment api, telegram api, telegram stars api, telegram premium api, telegram gifts api, nft api, ton api, fragment.com, portals, mrkt, getgems.

Base URL: `https://api.dev-o.ir`

Get your token from [@SamaritanApiBot](https://t.me/SamaritanApiBot).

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

Every endpoint has a named method. Query parameters go in `params`, JSON bodies go in `body`.

Full documentation: https://api.dev-o.ir/docs

## Examples

Ready-to-run examples for every endpoint, grouped by product, in `python/examples/`, `node/examples/` and `php/examples/`: `balance`, `stars`, `premium`, `ads`, `gifts`, `nft`, `usernames`, `numbers`, `ton`, `wallet`, `giveaway`, `rental`, `channels`, `cashout`, `callbacks`. Replace `YOUR_TOKEN` with your token and run the file, for example `python3 python/examples/stars.py`.
