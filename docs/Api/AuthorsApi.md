# Abliteration\Client\AuthorsApi

Model publishers, aggregated.

All URIs are relative to https://abliteration.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getAuthor()**](AuthorsApi.md#getAuthor) | **GET** /api/v1/authors/{id} | Get one author |
| [**listAuthors()**](AuthorsApi.md#listAuthors) | **GET** /api/v1/authors | List authors |


## `getAuthor()`

```php
getAuthor($id): \Abliteration\Client\Model\GetAuthor200Response
```

Get one author

Cost: 1 credit.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Abliteration\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Abliteration\Client\Api\AuthorsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = mlabonne; // string

try {
    $result = $apiInstance->getAuthor($id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AuthorsApi->getAuthor: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |

### Return type

[**\Abliteration\Client\Model\GetAuthor200Response**](../Model/GetAuthor200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listAuthors()`

```php
listAuthors($sort, $limit, $offset): \Abliteration\Client\Model\ListAuthors200Response
```

List authors

Cost: 5-15 credits, by rows returned.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Abliteration\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Abliteration\Client\Api\AuthorsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$sort = 'total_downloads'; // string | Bare key is DESC (largest first); a leading `-` flips to ASC. Aliases: `downloads` == `total_downloads`, `models` == `total_models`, `likes` == `total_likes`.
$limit = 50; // int | Rows to return, 1 to 1000. The cap is 1000 rows per call: larger values are clamped to 1000, so page with `offset` by the number of rows you actually received. 0, negative and non-numeric values are rejected with 400 and not billed.
$offset = 0; // int | Rows to skip, 0 or more. Negative and non-numeric values are rejected with 400 and not billed.

try {
    $result = $apiInstance->listAuthors($sort, $limit, $offset);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AuthorsApi->listAuthors: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **sort** | **string**| Bare key is DESC (largest first); a leading &#x60;-&#x60; flips to ASC. Aliases: &#x60;downloads&#x60; &#x3D;&#x3D; &#x60;total_downloads&#x60;, &#x60;models&#x60; &#x3D;&#x3D; &#x60;total_models&#x60;, &#x60;likes&#x60; &#x3D;&#x3D; &#x60;total_likes&#x60;. | [optional] [default to &#39;total_downloads&#39;] |
| **limit** | **int**| Rows to return, 1 to 1000. The cap is 1000 rows per call: larger values are clamped to 1000, so page with &#x60;offset&#x60; by the number of rows you actually received. 0, negative and non-numeric values are rejected with 400 and not billed. | [optional] [default to 50] |
| **offset** | **int**| Rows to skip, 0 or more. Negative and non-numeric values are rejected with 400 and not billed. | [optional] [default to 0] |

### Return type

[**\Abliteration\Client\Model\ListAuthors200Response**](../Model/ListAuthors200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
