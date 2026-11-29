# Abliteration\Client\DatasetsApi

Alignment datasets and passports.

All URIs are relative to https://abliteration.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getDataset()**](DatasetsApi.md#getDataset) | **GET** /api/v1/datasets/{id} | Get one dataset |
| [**listDatasets()**](DatasetsApi.md#listDatasets) | **GET** /api/v1/datasets | List datasets |


## `getDataset()`

```php
getDataset($id): \Abliteration\Client\Model\GetDataset200Response
```

Get one dataset

Cost: 1 credit. The passport is null for datasets that do not have one yet.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Abliteration\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Abliteration\Client\Api\DatasetsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = mlabonne/orpo-dpo-mix-40k; // string

try {
    $result = $apiInstance->getDataset($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DatasetsApi->getDataset: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |

### Return type

[**\Abliteration\Client\Model\GetDataset200Response**](../Model/GetDataset200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listDatasets()`

```php
listDatasets($category, $author, $license, $sort, $limit, $offset): \Abliteration\Client\Model\ListDatasets200Response
```

List datasets

Cost: 5-15 credits, by rows returned.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Abliteration\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Abliteration\Client\Api\DatasetsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$category = 'category_example'; // string | Workflow stage, for example heal or extract.
$author = 'author_example'; // string | Publisher handle, case-insensitive.
$license = 'license_example'; // string | License string as published.
$sort = 'downloads'; // string | Bare key is the natural direction (downloads/likes = most first, dates = newest first). A leading `-` flips it. `created` and `first_seen` are aliases for the full column names.
$limit = 50; // int | Rows to return, 1 to 1000. The cap is 1000 rows per call: larger values are clamped to 1000, so page with `offset` by the number of rows you actually received. 0, negative and non-numeric values are rejected with 400 and not billed.
$offset = 0; // int | Rows to skip, 0 or more. Negative and non-numeric values are rejected with 400 and not billed.

try {
    $result = $apiInstance->listDatasets($category, $author, $license, $sort, $limit, $offset);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DatasetsApi->listDatasets: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **category** | **string**| Workflow stage, for example heal or extract. | [optional] |
| **author** | **string**| Publisher handle, case-insensitive. | [optional] |
| **license** | **string**| License string as published. | [optional] |
| **sort** | **string**| Bare key is the natural direction (downloads/likes &#x3D; most first, dates &#x3D; newest first). A leading &#x60;-&#x60; flips it. &#x60;created&#x60; and &#x60;first_seen&#x60; are aliases for the full column names. | [optional] [default to &#39;downloads&#39;] |
| **limit** | **int**| Rows to return, 1 to 1000. The cap is 1000 rows per call: larger values are clamped to 1000, so page with &#x60;offset&#x60; by the number of rows you actually received. 0, negative and non-numeric values are rejected with 400 and not billed. | [optional] [default to 50] |
| **offset** | **int**| Rows to skip, 0 or more. Negative and non-numeric values are rejected with 400 and not billed. | [optional] [default to 0] |

### Return type

[**\Abliteration\Client\Model\ListDatasets200Response**](../Model/ListDatasets200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
