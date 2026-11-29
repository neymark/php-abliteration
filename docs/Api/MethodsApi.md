# Abliteration\Client\MethodsApi

The M-code classification taxonomy: M-codes 2.0 families with taxonomy&#x3D;2.0; the deprecated 1.0 codes without it.

All URIs are relative to https://abliteration.org, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getMethod()**](MethodsApi.md#getMethod) | **GET** /api/v1/methods/{id} | Get one method |
| [**listMethods()**](MethodsApi.md#listMethods) | **GET** /api/v1/methods | List the method taxonomy |


## `getMethod()`

```php
getMethod($id, $taxonomy): \Abliteration\Client\Model\GetMethod200Response
```

Get one method

Cost: 1 credit. With `taxonomy=2.0` the id is an M-codes 2.0 family (M1, M10, M11, M6, M12, M0, M1-M10 for the undetermined family, M%3F for M?, %3F for ?); without it, an M-codes 1.0 code (deprecated, removed on 2027-03-31): M1, M2, M3, M4, M5, M5-frankenstein, M6, M7, M8, M-uncensored, unknown.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Abliteration\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Abliteration\Client\Api\MethodsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$id = 'id_example'; // string
$taxonomy = 'taxonomy_example'; // string | `2.0` for an M-codes 2.0 family. Omitted: a deprecated M-codes 1.0 code.

try {
    $result = $apiInstance->getMethod($id, $taxonomy);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MethodsApi->getMethod: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **id** | **string**|  | |
| **taxonomy** | **string**| &#x60;2.0&#x60; for an M-codes 2.0 family. Omitted: a deprecated M-codes 1.0 code. | [optional] |

### Return type

[**\Abliteration\Client\Model\GetMethod200Response**](../Model/GetMethod200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listMethods()`

```php
listMethods($taxonomy): \Abliteration\Client\Model\ListMethods200Response
```

List the method taxonomy

Cost: 5-15 credits. Every code is returned, including ones with no models. With `taxonomy=2.0`: the M-codes 2.0 families with their texts and variants. Without it: the M-codes 1.0 codes, each row marked deprecated (removed on 2027-03-31).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer authorization: bearerAuth
$config = Abliteration\Client\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Abliteration\Client\Api\MethodsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$taxonomy = 'taxonomy_example'; // string | `2.0` for the M-codes 2.0 families. Omitted: the deprecated M-codes 1.0 codes.

try {
    $result = $apiInstance->listMethods($taxonomy);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MethodsApi->listMethods: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **taxonomy** | **string**| &#x60;2.0&#x60; for the M-codes 2.0 families. Omitted: the deprecated M-codes 1.0 codes. | [optional] |

### Return type

[**\Abliteration\Client\Model\ListMethods200Response**](../Model/ListMethods200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
