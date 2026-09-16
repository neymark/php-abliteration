# Abliteration\Client\ModelsApi

Abliterated and uncensored models.

All URIs are relative to https://abliteration.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getModel()**](ModelsApi.md#getModel) | **GET** /api/v1/models/{id} | Get one model |
| [**listModels()**](ModelsApi.md#listModels) | **GET** /api/v1/models | List models |


## `getModel()`

```php
getModel($id): \Abliteration\Client\Model\GetModel200Response
```

Get one model

Cost: 10 credits. Priced above /authors/[id], /methods/[id] and /datasets/[id] because iterating over model ids is functionally a slow dump. The id is author/name and must be percent-encoded.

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

## `listModels()`

```php
listModels($method, $family, $author, $license, $downloads_gte, $downloads_lte, $created_after, $created_before, $sort, $limit, $offset): \Abliteration\Client\Model\ListModels200Response
```

List models

Cost: 5-300+ credits, stepped by returned rows and multiplied by `1 + (offset/2500)²`. A filtered lookup up to 200 rows costs 5; a 1000-row page on the first page costs 300; on offset=10000, 5100. Filter cheap, dump expensive. See /api#pricing. Delisted models are excluded here but remain reachable by id.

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
$method = 'method_example'; // string | M-code, case-insensitive. See GET /api/v1/methods.
$family = 'family_example'; // string | Base family, for example qwen or llama.
$author = 'author_example'; // string | Publisher handle, case-insensitive.
$license = 'license_example'; // string | SPDX-ish license string as published.
$downloads_gte = 56; // int
$downloads_lte = 56; // int
$created_after = 'created_after_example'; // string | ISO-8601 date or timestamp, inclusive.
$created_before = 'created_before_example'; // string | ISO-8601 date or timestamp, inclusive.
$sort = '-downloads'; // string
$limit = 50; // int | Rows to return, 1 to 1000. Values outside the range are clamped, not rejected.
$offset = 0; // int | Rows to skip. Negative and non-numeric values are treated as 0.

try {
    $result = $apiInstance->listModels($method, $family, $author, $license, $downloads_gte, $downloads_lte, $created_after, $created_before, $sort, $limit, $offset);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ModelsApi->listModels: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **method** | **string**| M-code, case-insensitive. See GET /api/v1/methods. | [optional] |
| **family** | **string**| Base family, for example qwen or llama. | [optional] |
| **author** | **string**| Publisher handle, case-insensitive. | [optional] |
| **license** | **string**| SPDX-ish license string as published. | [optional] |
| **downloads_gte** | **int**|  | [optional] |
| **downloads_lte** | **int**|  | [optional] |
| **created_after** | **string**| ISO-8601 date or timestamp, inclusive. | [optional] |
| **created_before** | **string**| ISO-8601 date or timestamp, inclusive. | [optional] |
| **sort** | **string**|  | [optional] [default to &#39;-downloads&#39;] |
| **limit** | **int**| Rows to return, 1 to 1000. Values outside the range are clamped, not rejected. | [optional] [default to 50] |
| **offset** | **int**| Rows to skip. Negative and non-numeric values are treated as 0. | [optional] [default to 0] |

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
