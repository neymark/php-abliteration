# abliteration/abliteration (PHP)

Auto-generated PHP client for the [abliteration.org](https://abliteration.org) catalog API. Covers every route on `/api/v1` with typed models.

Requires PHP 7.4+ or 8.0+, uses Guzzle for HTTP.

## Install

```bash
composer require abliteration/abliteration
```

## Get a key

Generate a Bearer token at <https://abliteration.org/shop/account#api-keys>.

## Quick start

```php
<?php
require_once 'vendor/autoload.php';

$config = Abliteration\Client\Configuration::getDefaultConfiguration()
    ->setAccessToken(getenv('ABLITERATION_API_KEY'));

$api = new Abliteration\Client\Api\ModelsApi(
    new GuzzleHttp\Client(),
    $config
);

$result = $api->listModels(
    method_family: 'M10',
    limit: 5
);

foreach ($result->getData() as $m) {
    echo $m->getId() . ' - ' . $m->getDownloads() . PHP_EOL;
}
echo 'spent: ' . $result->getCost() . ', wallet: ' . $result->getCreditsRemaining() . PHP_EOL;
```

Full API docs: <https://abliteration.org/api>

## Available APIs

- `ModelsApi` - list and detail
- `MethodsApi` - the M-codes 2.0 families (`taxonomy: '2.0'`); without it, the M-codes 1.0 codes, deprecated and removed by the API on 2027-03-31
- `IndicesApi` - DAI, Freedom Velocity, Weaponization, F2W Latency
- `AuthorsApi`, `DatasetsApi`, `TimelineApi`

## Alternatives

- Python: `pip install abliteration`
- Ruby: `gem install abliteration`
- Rust: `cargo add abliteration`
- TypeScript: `npm install @abliteration/sdk`
- .NET: `dotnet add package abliteration`
- CLI (Node): `npm install -g @abliteration/cli`
- HTTP directly: any PHP HTTP client + `Authorization: Bearer` header

## License

MIT.

---

*This client is auto-generated from the OpenAPI spec at [/api/v1/openapi.json](https://abliteration.org/api/v1/openapi.json) using [openapi-generator](https://openapi-generator.tech).*
