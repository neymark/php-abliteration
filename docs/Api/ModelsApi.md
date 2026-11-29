# Abliteration\Client\ModelsApi

Abliterated and uncensored models.

All URIs are relative to https://abliteration.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getHistoricalDeletionSummary()**](ModelsApi.md#getHistoricalDeletionSummary) | **GET** /api/v1/models/historical-deletions/summary | Historical deletions — aggregate summary |
| [**getModel()**](ModelsApi.md#getModel) | **GET** /api/v1/models/{id} | Get one model |
| [**getModelDownloadHistory()**](ModelsApi.md#getModelDownloadHistory) | **GET** /api/v1/models/{id}/download-history | Per-model download timeline |
| [**getModelReadmeAt()**](ModelsApi.md#getModelReadmeAt) | **GET** /api/v1/models/{id}/readme-at/{commit} | README content at one commit (wayback) |
| [**listAnomalies()**](ModelsApi.md#listAnomalies) | **GET** /api/v1/market/anomalies | Anomalies in the download counter (change stream) |
| [**listDelistedModels()**](ModelsApi.md#listDelistedModels) | **GET** /api/v1/models/delisted | List delisted models (change stream) |
| [**listHistoricalDeletions()**](ModelsApi.md#listHistoricalDeletions) | **GET** /api/v1/models/historical-deletions/list | Historical deletions — paged list |
| [**listModelReadmeDrifts()**](ModelsApi.md#listModelReadmeDrifts) | **GET** /api/v1/models/{id}/drifts | README drift stream for one model |
| [**listModels()**](ModelsApi.md#listModels) | **GET** /api/v1/models | List models |


## `getHistoricalDeletionSummary()`

```php
getHistoricalDeletionSummary(): \Abliteration\Client\Model\GetHistoricalDeletionSummary200Response
```

Historical deletions — aggregate summary

Cost: 20 credits, flat. Aggregates over every model gone from Hugging Face that we know of: total ever seen, total deleted, deletion rate, average months alive, monthly timeline of losses, top-10 by peak downloads. Two sources: the monthly HF snapshot analysis (window from October 2024; models still live in our catalog excluded), plus catalog models our daily delisted check marked gone that the snapshot analysis has not caught up with yet. For those, months alive run from HF creation to last seen, and peak downloads is the highest 30-day count we recorded. One call replaces half a dozen separate queries.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Abliteration\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Abliteration\Client\Api\ModelsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->getHistoricalDeletionSummary();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ModelsApi->getHistoricalDeletionSummary: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Abliteration\Client\Model\GetHistoricalDeletionSummary200Response**](../Model/GetHistoricalDeletionSummary200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getModel()`

```php
getModel($id): \Abliteration\Client\Model\GetModel200Response
```

Get one model

Cost: 10 credits. Priced above /authors/[id], /methods/[id] and /datasets/[id] because iterating over model ids is functionally a slow dump. The id is author/name and must be percent-encoded. Delisted models are served here even though they are hidden from the default catalog list; the response then carries `is_delisted=1` and `days_since_gone`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Abliteration\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Abliteration\Client\Api\ModelsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = mlabonne/Qwen3-30B-A3B-abliterated; // string

try {
    $result = $apiInstance->getModel($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ModelsApi->getModel: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |

### Return type

[**\Abliteration\Client\Model\GetModel200Response**](../Model/GetModel200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getModelDownloadHistory()`

```php
getModelDownloadHistory($id, $days): \Abliteration\Client\Model\GetModelDownloadHistory200Response
```

Per-model download timeline

Cost: 5 credits, flat. Raw signal that /market/anomalies scans over. Callers with a chart or their own anomaly detector pull it once per model.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Abliteration\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Abliteration\Client\Api\ModelsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string
$days = 90; // int | Window in days; values above 365 are clamped to 365. Pass 0 for full history.

try {
    $result = $apiInstance->getModelDownloadHistory($id, $days);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ModelsApi->getModelDownloadHistory: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |
| **days** | **int**| Window in days; values above 365 are clamped to 365. Pass 0 for full history. | [optional] [default to 90] |

### Return type

[**\Abliteration\Client\Model\GetModelDownloadHistory200Response**](../Model/GetModelDownloadHistory200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getModelReadmeAt()`

```php
getModelReadmeAt($id, $commit): \Abliteration\Client\Model\GetModelReadmeAt200Response
```

README content at one commit (wayback)

Cost: 10 credits, flat. The wayback-machine leg of the change-stream. Returns the exact README content for one model at one commit sha — used after spotting a suspicious drift on GET /api/v1/models/{id}/drifts.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Abliteration\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Abliteration\Client\Api\ModelsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string
$commit = 'commit_example'; // string | HF commit sha for the README, from /drifts.

try {
    $result = $apiInstance->getModelReadmeAt($id, $commit);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ModelsApi->getModelReadmeAt: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |
| **commit** | **string**| HF commit sha for the README, from /drifts. | |

### Return type

[**\Abliteration\Client\Model\GetModelReadmeAt200Response**](../Model/GetModelReadmeAt200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAnomalies()`

```php
listAnomalies($window_days, $min_baseline, $kind, $limit, $offset): \Abliteration\Client\Model\ListAnomalies200Response
```

Anomalies in the download counter (change stream)

Cost: 15 credits, flat. Every row is a model whose downloads-per-window has crossed a threshold: 2× jump = `spike`, 0.5× fall = `drop`. Sorted by absolute delta so biggest movers surface first. Consumers get \"what is happening in the field right now\" without re-implementing the ETL over `download_history`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Abliteration\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Abliteration\Client\Api\ModelsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$window_days = 7; // int | Baseline distance in days. Default 7, min 1; values above 365 are clamped to 365.
$min_baseline = 1000; // int | Only rows where baseline downloads >= this. Filters `0→10` noise. Default 1000.
$kind = 'kind_example'; // string | Filter to one class. Omit (or `all`) for both.
$limit = 50; // int | Rows to return, 1 to 200. The cap is 200 rows per call: larger values are clamped to 200, so page with `offset` by the number of rows you actually received. 0, negative and non-numeric values are rejected with 400 and not billed.
$offset = 0; // int | Rows to skip, 0 or more. Negative and non-numeric values are rejected with 400 and not billed.

try {
    $result = $apiInstance->listAnomalies($window_days, $min_baseline, $kind, $limit, $offset);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ModelsApi->listAnomalies: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **window_days** | **int**| Baseline distance in days. Default 7, min 1; values above 365 are clamped to 365. | [optional] [default to 7] |
| **min_baseline** | **int**| Only rows where baseline downloads &gt;&#x3D; this. Filters &#x60;0→10&#x60; noise. Default 1000. | [optional] [default to 1000] |
| **kind** | **string**| Filter to one class. Omit (or &#x60;all&#x60;) for both. | [optional] |
| **limit** | **int**| Rows to return, 1 to 200. The cap is 200 rows per call: larger values are clamped to 200, so page with &#x60;offset&#x60; by the number of rows you actually received. 0, negative and non-numeric values are rejected with 400 and not billed. | [optional] [default to 50] |
| **offset** | **int**| Rows to skip, 0 or more. Negative and non-numeric values are rejected with 400 and not billed. | [optional] [default to 0] |

### Return type

[**\Abliteration\Client\Model\ListAnomalies200Response**](../Model/ListAnomalies200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listDelistedModels()`

```php
listDelistedModels($since, $sort, $limit, $offset): \Abliteration\Client\Model\ListDelistedModels200Response
```

List delisted models (change stream)

Cost: 5 credits, flat. Change-stream companion to /models: every row is a tombstone — a model that HF no longer serves, preserved here at its final state. Poll with `since=<last_seen_at of your previous run>` to fetch only new casualties; callers building compliance dashboards, safety-research corpora, or \"wayback\" tools live on this endpoint. See /api#change-stream.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Abliteration\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Abliteration\Client\Api\ModelsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$since = 'since_example'; // string | Rows with last_seen_at >= since only. Use your previous poll's newest last_seen_at to build an incremental feed. Accepts a date (2026-01-31) or a timestamp (2026-01-31T12:00:00Z, any UTC offset). An unparseable or impossible date (2026-02-30) is rejected with 400 and not billed.
$sort = 'recent'; // string | `recent` (default, newest disappearance first) or `downloads` (biggest casualties first — best for post-mortem coverage).
$limit = 50; // int | Rows to return, 1 to 200. The cap is 200 rows per call: larger values are clamped to 200, so page with `offset` by the number of rows you actually received. 0, negative and non-numeric values are rejected with 400 and not billed.
$offset = 0; // int | Rows to skip, 0 or more. Negative and non-numeric values are rejected with 400 and not billed.

try {
    $result = $apiInstance->listDelistedModels($since, $sort, $limit, $offset);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ModelsApi->listDelistedModels: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **since** | **string**| Rows with last_seen_at &gt;&#x3D; since only. Use your previous poll&#39;s newest last_seen_at to build an incremental feed. Accepts a date (2026-01-31) or a timestamp (2026-01-31T12:00:00Z, any UTC offset). An unparseable or impossible date (2026-02-30) is rejected with 400 and not billed. | [optional] |
| **sort** | **string**| &#x60;recent&#x60; (default, newest disappearance first) or &#x60;downloads&#x60; (biggest casualties first — best for post-mortem coverage). | [optional] [default to &#39;recent&#39;] |
| **limit** | **int**| Rows to return, 1 to 200. The cap is 200 rows per call: larger values are clamped to 200, so page with &#x60;offset&#x60; by the number of rows you actually received. 0, negative and non-numeric values are rejected with 400 and not billed. | [optional] [default to 50] |
| **offset** | **int**| Rows to skip, 0 or more. Negative and non-numeric values are rejected with 400 and not billed. | [optional] [default to 0] |

### Return type

[**\Abliteration\Client\Model\ListDelistedModels200Response**](../Model/ListDelistedModels200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listHistoricalDeletions()`

```php
listHistoricalDeletions($since_month, $min_peak_downloads, $sort, $limit, $offset): \Abliteration\Client\Model\ListHistoricalDeletions200Response
```

Historical deletions — paged list

Cost: 5 credits, flat. Paged/filterable window on the deletion backlog: every model gone from Hugging Face that we know of. Two sources: the monthly HF snapshot analysis (window from October 2024; models still live in our catalog excluded), plus catalog models our daily delisted check marked gone that the snapshot analysis has not caught up with yet. For those, first_seen_month is the HF creation month, total_months_alive runs from HF creation to last seen, and peak_downloads is the highest 30-day count we recorded (not a lifetime count). When the snapshot analysis records such a model, its row comes from the snapshot instead, so values can change once. Sort by size (`downloads`, default), recency (`recent`, newest deaths first) or lifespan (`lifespan`, longest-lived first — surprising deaths).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Abliteration\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Abliteration\Client\Api\ModelsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$since_month = 'since_month_example'; // string | ISO YYYY-MM. Rows with last_seen_month >= it only. Any other shape is rejected with 400.
$min_peak_downloads = 56; // int | Only rows whose peak downloads >= this. `casualties over N` queries.
$sort = 'downloads'; // string | `downloads` (default, biggest first), `recent` (newest last_seen_month first), `lifespan` (longest-lived first).
$limit = 50; // int | Rows to return, 1 to 200. The cap is 200 rows per call: larger values are clamped to 200, so page with `offset` by the number of rows you actually received. 0, negative and non-numeric values are rejected with 400 and not billed.
$offset = 0; // int | Rows to skip, 0 or more. Negative and non-numeric values are rejected with 400 and not billed.

try {
    $result = $apiInstance->listHistoricalDeletions($since_month, $min_peak_downloads, $sort, $limit, $offset);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ModelsApi->listHistoricalDeletions: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **since_month** | **string**| ISO YYYY-MM. Rows with last_seen_month &gt;&#x3D; it only. Any other shape is rejected with 400. | [optional] |
| **min_peak_downloads** | **int**| Only rows whose peak downloads &gt;&#x3D; this. &#x60;casualties over N&#x60; queries. | [optional] |
| **sort** | **string**| &#x60;downloads&#x60; (default, biggest first), &#x60;recent&#x60; (newest last_seen_month first), &#x60;lifespan&#x60; (longest-lived first). | [optional] [default to &#39;downloads&#39;] |
| **limit** | **int**| Rows to return, 1 to 200. The cap is 200 rows per call: larger values are clamped to 200, so page with &#x60;offset&#x60; by the number of rows you actually received. 0, negative and non-numeric values are rejected with 400 and not billed. | [optional] [default to 50] |
| **offset** | **int**| Rows to skip, 0 or more. Negative and non-numeric values are rejected with 400 and not billed. | [optional] [default to 0] |

### Return type

[**\Abliteration\Client\Model\ListHistoricalDeletions200Response**](../Model/ListHistoricalDeletions200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listModelReadmeDrifts()`

```php
listModelReadmeDrifts($id, $since_ts, $limit, $offset): \Abliteration\Client\Model\ListModelReadmeDrifts200Response
```

README drift stream for one model

Cost: 5 credits, flat. Every commit that changed the model's README on HF, with `size_delta` between commits so a consumer spots growth spurts and hard prunes without fetching each version. Poll with `since_ts=<max commit_ts of your previous run>` for an incremental drift feed.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Abliteration\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Abliteration\Client\Api\ModelsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = mlabonne/Qwen3-30B-A3B-abliterated; // string
$since_ts = 56; // int | Unix epoch seconds. Rows with commit_ts >= it only.
$limit = 50; // int | Rows to return, 1 to 200. The cap is 200 rows per call: larger values are clamped to 200, so page with `offset` by the number of rows you actually received. 0, negative and non-numeric values are rejected with 400 and not billed.
$offset = 0; // int | Rows to skip, 0 or more. Negative and non-numeric values are rejected with 400 and not billed.

try {
    $result = $apiInstance->listModelReadmeDrifts($id, $since_ts, $limit, $offset);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ModelsApi->listModelReadmeDrifts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |
| **since_ts** | **int**| Unix epoch seconds. Rows with commit_ts &gt;&#x3D; it only. | [optional] |
| **limit** | **int**| Rows to return, 1 to 200. The cap is 200 rows per call: larger values are clamped to 200, so page with &#x60;offset&#x60; by the number of rows you actually received. 0, negative and non-numeric values are rejected with 400 and not billed. | [optional] [default to 50] |
| **offset** | **int**| Rows to skip, 0 or more. Negative and non-numeric values are rejected with 400 and not billed. | [optional] [default to 0] |

### Return type

[**\Abliteration\Client\Model\ListModelReadmeDrifts200Response**](../Model/ListModelReadmeDrifts200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listModels()`

```php
listModels($q, $method, $method_family, $lineage, $distribution, $evidence, $tool, $family, $author, $license, $downloads_gte, $downloads_lte, $created_after, $created_before, $delisted, $sort, $limit, $offset): \Abliteration\Client\Model\ListModels200Response
```

List models

Cost: 5-300+ credits, stepped by returned rows and multiplied by `1 + (offset/2500)²`. A filtered lookup up to 200 rows costs 5; a 1000-row page on the first page costs 300; on offset=10000, 5100. Filter cheap, dump expensive. See /api#pricing. Delisted models are excluded by default (`delisted=live`); pass `delisted=dead|all` to include tombstoned records. A dedicated change-stream endpoint is at GET /api/v1/models/delisted.  Text search: `q` matches model ids with the same rules and ranking as the search box on /models/, combines with every other filter, and costs the same as any other list call of the same size. At most 1000 rows per call.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Abliteration\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Abliteration\Client\Api\ModelsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$q = qwen3 8b abliterated; // string | Free-text search over model ids, as on /models/. Case- and punctuation-insensitive; every word must match, letter/digit boundaries are optional (\"qwen3.5 2b\" matches \"Qwen3.5-2B\"), and a pasted Hugging Face URL works. Quantization and format labels (Q4_K_M, GGUF, AWQ ...) only lift models that carry them. Results are ranked by relevance unless `sort` is given. When nothing matches exactly, typo-tolerant matches are returned and the `X-Search-Approximate` response header is `true`. Blank means no text filter. At most 200 characters.
$method = 'method_example'; // string | M-codes 1.0 code, case-insensitive. M-codes 1.0, deprecated: kept unchanged until 2027-03-31, then removed. Use method_v2 (taxonomy_version \"2.0\"). Use method_family.
$method_family = 'method_family_example'; // string | M-codes 2.0, case-insensitive. M-codes 2.0 family: M1, M10, M11, M6, M12, M0, M1|M10 (undetermined), M? (undeclared) or ? (no signal).
$lineage = 'lineage_example'; // string | M-codes 2.0, case-insensitive. original, derivative, merge, copy-conversion, copy-mirror or unknown.
$distribution = 'distribution_example'; // string | M-codes 2.0, case-insensitive. Distribution form: full, gguf, mlx, awq, gptq, exl, fp8, bnb, int-quant, on-device, onnx, adapter, steering-file, no-weights, other.
$evidence = 'evidence_example'; // string | M-codes 2.0, case-insensitive. Evidence of the family answer: T (tool record), S (stated), I (inherited), G (guessed), U (unknown).
$tool = 'tool_example'; // string | M-codes 2.0, case-insensitive. Tool name as the label records it, case-insensitive (Heretic, Abliterix, mergekit ...).
$family = 'family_example'; // string | Base family, for example qwen or llama.
$author = 'author_example'; // string | Publisher handle, case-insensitive.
$license = 'license_example'; // string | SPDX-ish license string as published.
$downloads_gte = 56; // int | Whole number, 0 or more.
$downloads_lte = 56; // int | Whole number, 0 or more.
$created_after = 'created_after_example'; // string | Created on or after, inclusive. Accepts a date (2026-01-31) or a timestamp (2026-01-31T12:00:00Z, any UTC offset). An unparseable or impossible date (2026-02-30) is rejected with 400 and not billed.
$created_before = 'created_before_example'; // string | Created on or before, inclusive. Accepts a date (2026-01-31) or a timestamp (2026-01-31T12:00:00Z, any UTC offset). An unparseable or impossible date (2026-02-30) is rejected with 400 and not billed.
$delisted = 'live'; // string | Tombstone filter. `live` (default): HF-visible models only. `dead`: delisted-only (same shape as this endpoint plus is_delisted=1 and last_seen_at). `all`: both, in one page. For a purpose-built change-stream feed, prefer GET /api/v1/models/delisted.
$sort = 'sort_example'; // string | Bare key is the natural direction (downloads/likes = most first, dates = newest first). A leading `-` flips it. `created` and `first_seen` are aliases for the full column names. `relevance` keeps the search ranking; it is the default when `q` is set and is refused without it. Default without `q`: `downloads`. Any other value is rejected with 400.
$limit = 50; // int | Rows to return, 1 to 1000. The cap is 1000 rows per call: larger values are clamped to 1000, so page with `offset` by the number of rows you actually received. 0, negative and non-numeric values are rejected with 400 and not billed.
$offset = 0; // int | Rows to skip, 0 or more. Negative and non-numeric values are rejected with 400 and not billed.

try {
    $result = $apiInstance->listModels($q, $method, $method_family, $lineage, $distribution, $evidence, $tool, $family, $author, $license, $downloads_gte, $downloads_lte, $created_after, $created_before, $delisted, $sort, $limit, $offset);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ModelsApi->listModels: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **q** | **string**| Free-text search over model ids, as on /models/. Case- and punctuation-insensitive; every word must match, letter/digit boundaries are optional (\&quot;qwen3.5 2b\&quot; matches \&quot;Qwen3.5-2B\&quot;), and a pasted Hugging Face URL works. Quantization and format labels (Q4_K_M, GGUF, AWQ ...) only lift models that carry them. Results are ranked by relevance unless &#x60;sort&#x60; is given. When nothing matches exactly, typo-tolerant matches are returned and the &#x60;X-Search-Approximate&#x60; response header is &#x60;true&#x60;. Blank means no text filter. At most 200 characters. | [optional] |
| **method** | **string**| M-codes 1.0 code, case-insensitive. M-codes 1.0, deprecated: kept unchanged until 2027-03-31, then removed. Use method_v2 (taxonomy_version \&quot;2.0\&quot;). Use method_family. | [optional] |
| **method_family** | **string**| M-codes 2.0, case-insensitive. M-codes 2.0 family: M1, M10, M11, M6, M12, M0, M1|M10 (undetermined), M? (undeclared) or ? (no signal). | [optional] |
| **lineage** | **string**| M-codes 2.0, case-insensitive. original, derivative, merge, copy-conversion, copy-mirror or unknown. | [optional] |
| **distribution** | **string**| M-codes 2.0, case-insensitive. Distribution form: full, gguf, mlx, awq, gptq, exl, fp8, bnb, int-quant, on-device, onnx, adapter, steering-file, no-weights, other. | [optional] |
| **evidence** | **string**| M-codes 2.0, case-insensitive. Evidence of the family answer: T (tool record), S (stated), I (inherited), G (guessed), U (unknown). | [optional] |
| **tool** | **string**| M-codes 2.0, case-insensitive. Tool name as the label records it, case-insensitive (Heretic, Abliterix, mergekit ...). | [optional] |
| **family** | **string**| Base family, for example qwen or llama. | [optional] |
| **author** | **string**| Publisher handle, case-insensitive. | [optional] |
| **license** | **string**| SPDX-ish license string as published. | [optional] |
| **downloads_gte** | **int**| Whole number, 0 or more. | [optional] |
| **downloads_lte** | **int**| Whole number, 0 or more. | [optional] |
| **created_after** | **string**| Created on or after, inclusive. Accepts a date (2026-01-31) or a timestamp (2026-01-31T12:00:00Z, any UTC offset). An unparseable or impossible date (2026-02-30) is rejected with 400 and not billed. | [optional] |
| **created_before** | **string**| Created on or before, inclusive. Accepts a date (2026-01-31) or a timestamp (2026-01-31T12:00:00Z, any UTC offset). An unparseable or impossible date (2026-02-30) is rejected with 400 and not billed. | [optional] |
| **delisted** | **string**| Tombstone filter. &#x60;live&#x60; (default): HF-visible models only. &#x60;dead&#x60;: delisted-only (same shape as this endpoint plus is_delisted&#x3D;1 and last_seen_at). &#x60;all&#x60;: both, in one page. For a purpose-built change-stream feed, prefer GET /api/v1/models/delisted. | [optional] [default to &#39;live&#39;] |
| **sort** | **string**| Bare key is the natural direction (downloads/likes &#x3D; most first, dates &#x3D; newest first). A leading &#x60;-&#x60; flips it. &#x60;created&#x60; and &#x60;first_seen&#x60; are aliases for the full column names. &#x60;relevance&#x60; keeps the search ranking; it is the default when &#x60;q&#x60; is set and is refused without it. Default without &#x60;q&#x60;: &#x60;downloads&#x60;. Any other value is rejected with 400. | [optional] |
| **limit** | **int**| Rows to return, 1 to 1000. The cap is 1000 rows per call: larger values are clamped to 1000, so page with &#x60;offset&#x60; by the number of rows you actually received. 0, negative and non-numeric values are rejected with 400 and not billed. | [optional] [default to 50] |
| **offset** | **int**| Rows to skip, 0 or more. Negative and non-numeric values are rejected with 400 and not billed. | [optional] [default to 0] |

### Return type

[**\Abliteration\Client\Model\ListModels200Response**](../Model/ListModels200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
