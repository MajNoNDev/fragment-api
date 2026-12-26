# Fragment API — Telegram Stars, Premium, подарки и NFT API

[English](README.md) | [فارسی](README.fa.md) | Русский

Автоматические клиенты Fragment API на Python, Node.js и PHP для покупки Telegram Stars, Telegram Premium, коллекционных подарков, NFT, юзернеймов и номеров +888, отправки TON, аренды подарков и продажи каналов — на базе Samaritan API.

Ключевые слова: fragment api, telegram api, telegram stars api, telegram premium api, telegram gifts api, nft api, ton api, fragment.com, portals, mrkt, getgems.

Базовый URL: `https://api.dev-o.ir`

Получите токен в [@SamaritanApiBot](https://t.me/SamaritanApiBot).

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

У каждого эндпоинта есть именованный метод. Параметры запроса передаются в `params`, тело JSON — в `body`.

Полная документация: https://api.dev-o.ir/docs

## Примеры

Готовые примеры для каждого эндпоинта, сгруппированные по продуктам, в `python/examples/`, `node/examples/` и `php/examples/`: `balance`, `stars`, `premium`, `ads`, `gifts`, `nft`, `usernames`, `numbers`, `ton`, `wallet`, `giveaway`, `rental`, `channels`, `cashout`, `callbacks`. Замените `YOUR_TOKEN` своим токеном и запустите файл, например `python3 python/examples/stars.py`.
